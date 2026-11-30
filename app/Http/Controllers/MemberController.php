<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberPointLedger;
use App\Services\MemberLoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(protected MemberLoyaltyService $loyaltyService)
    {
    }

    /**
     * Kasir autocomplete search across all branches (WA-First / Name / Code).
     */
    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $members = $this->loyaltyService->searchMembers($query, 12);

        return response()->json([
            'success' => true,
            'members' => $members->map(fn (Member $m) => [
                'id' => $m->id,
                'member_code' => $m->member_code,
                'name' => $m->name,
                'phone_normalized' => $m->phone_normalized,
                'tier' => $m->tier,
                'points_balance' => (int) $m->points_balance,
                'referral_code' => $m->referral_code,
            ])->values(),
        ]);
    }

    /**
     * Quick member registration right inside Cashier modal (< 10 seconds).
     */
    public function quickStore(Request $request): JsonResponse
    {
        if (!Schema::hasTable('members')) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel member belum tersedia. Jalankan migrasi database terlebih dahulu.',
            ], 503);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'referral_code' => ['nullable', 'string', 'max:40'],
        ]);

        try {
            $actor = Auth::user();
            $member = DB::transaction(function () use ($validated, $actor) {
                return $this->loyaltyService->registerMember(
                    $validated,
                    $actor,
                    $actor?->branch,
                    false
                );
            });

            return response()->json([
                'success' => true,
                'message' => 'Member baru berhasil didaftarkan.',
                'member' => [
                    'id' => $member->id,
                    'member_code' => $member->member_code,
                    'name' => $member->name,
                    'phone_normalized' => $member->phone_normalized,
                    'tier' => $member->tier,
                    'points_balance' => (int) $member->points_balance,
                    'referral_code' => $member->referral_code,
                ],
            ], 201);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendaftarkan member: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin / Owner Member Directory.
     */
    public function index(Request $request): View
    {
        $tableReady = Schema::hasTable('members');
        $search = trim((string) $request->query('search', ''));
        $tierFilter = (string) $request->query('tier', 'all');
        $branchFilter = (string) $request->query('branch', 'all');

        $members = collect();
        $stats = [
            'total_members' => 0,
            'retail_count' => 0,
            'reseller_count' => 0,
            'active_points' => 0,
        ];
        $branches = collect();

        if ($tableReady) {
            $normalized = $this->loyaltyService->normalizePhone($search);

            $query = Member::query()
                ->with('referrer:id,name,member_code')
                ->withCount(['transactions', 'referrals']);

            if ($search !== '') {
                $query->where(function ($sub) use ($search, $normalized) {
                    $sub->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('member_code', 'LIKE', '%' . $search . '%')
                        ->orWhere('referral_code', 'LIKE', '%' . $search . '%')
                        ->orWhere('phone_normalized', 'LIKE', '%' . $search . '%');
                    if ($normalized !== '') {
                        $sub->orWhere('phone_normalized', 'LIKE', '%' . $normalized . '%');
                    }
                });
            }

            if (in_array($tierFilter, [Member::TIER_RETAIL, Member::TIER_RESELLER], true)) {
                $query->where('tier', $tierFilter);
            }

            if ($branchFilter !== 'all' && $branchFilter !== '') {
                $query->where('registered_branch', $branchFilter);
            }

            $members = $query->orderByDesc('id')->paginate(25)->withQueryString();

            $stats = [
                'total_members' => (int) Member::count(),
                'retail_count' => (int) Member::where('tier', Member::TIER_RETAIL)->count(),
                'reseller_count' => (int) Member::where('tier', Member::TIER_RESELLER)->count(),
                'active_points' => (int) Member::where('tier', Member::TIER_RETAIL)->sum('points_balance'),
            ];

            $branches = Member::whereNotNull('registered_branch')
                ->where('registered_branch', '!=', '')
                ->distinct()
                ->orderBy('registered_branch')
                ->pluck('registered_branch');
        }

        return view('admin.members.index', [
            'tableReady' => $tableReady,
            'members' => $members,
            'stats' => $stats,
            'branches' => $branches,
            'search' => $search,
            'tierFilter' => $tierFilter,
            'branchFilter' => $branchFilter,
        ]);
    }

    /**
     * Store full member (supports Retail & Reseller tier from Admin/Owner panel).
     */
    public function store(Request $request): RedirectResponse
    {
        if (!Schema::hasTable('members')) {
            return back()->with('error', 'Tabel member belum tersedia. Jalankan migrasi terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'tier' => ['required', 'in:retail,reseller'],
            'referral_code' => ['nullable', 'string', 'max:40'],
            'registered_branch' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $actor = Auth::user();
            $member = DB::transaction(function () use ($validated, $actor) {
                return $this->loyaltyService->registerMember(
                    $validated,
                    $actor,
                    $validated['registered_branch'] ?? $actor?->branch,
                    true
                );
            });

            return redirect()
                ->route('admin.members.show', $member)
                ->with('success', "Member {$member->name} ({$member->member_code}) berhasil ditambahkan.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show member profile, point ledger history, referrals, and transactions.
     */
    public function show(Member $member): View
    {
        $member->load(['referrer:id,name,member_code,phone_normalized', 'registrar:id,name']);

        $ledgers = Schema::hasTable('member_point_ledgers')
            ? MemberPointLedger::with('transaction:id,transaction_code,total_price,branch,created_at', 'creator:id,name')
                ->where('member_id', $member->id)
                ->orderByDesc('id')
                ->paginate(25)
            : collect();

        $transactions = $member->transactions()
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $referrals = $member->referrals()
            ->select(['id', 'member_code', 'name', 'phone_normalized', 'tier', 'points_balance', 'created_at'])
            ->orderByDesc('id')
            ->get();

        $mergeCandidates = Member::where('id', '!=', $member->id)
            ->orderBy('name')
            ->limit(150)
            ->get(['id', 'member_code', 'name', 'phone_normalized', 'tier', 'points_balance']);

        return view('admin.members.show', compact('member', 'ledgers', 'transactions', 'referrals', 'mergeCandidates'));
    }

    /**
     * Update member identity, WA phone (canonicalized), tier, active state, or notes.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'tier' => ['required', 'in:retail,reseller'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $normalized = $this->loyaltyService->normalizePhone($validated['phone']);
        if (!$this->loyaltyService->isValidNormalizedPhone($normalized)) {
            return back()->with('error', 'Format nomor WhatsApp tidak valid. Gunakan awalan 08 atau 628.');
        }

        $duplicate = Member::where('phone_normalized', $normalized)
            ->where('id', '!=', $member->id)
            ->exists();
        if ($duplicate) {
            return back()->with('error', 'Nomor WhatsApp sudah dipakai oleh member lain. Gunakan fitur Gabung Akun jika terjadi duplikat.');
        }

        $member->update([
            'name' => trim($validated['name']),
            'phone_normalized' => $normalized,
            'tier' => $validated['tier'],
            'is_active' => $request->boolean('is_active', true),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Profil member berhasil diperbarui.');
    }

    /**
     * Manual point adjustment with immutable ledger entry.
     */
    public function adjustPoints(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'delta_points' => ['required', 'integer', 'not_in:0'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($member, $validated) {
                $this->loyaltyService->adjustPoints(
                    $member,
                    (int) $validated['delta_points'],
                    trim($validated['reason']),
                    Auth::user()
                );
            });

            return back()->with('success', 'Mutasi koreksi poin berhasil dicatat.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Merge a source duplicate member into another target member.
     */
    public function merge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_member_id' => ['required', 'integer', 'exists:members,id'],
            'target_member_id' => ['required', 'integer', 'exists:members,id', 'different:source_member_id'],
        ]);

        $source = Member::findOrFail((int) $validated['source_member_id']);
        $target = Member::findOrFail((int) $validated['target_member_id']);

        try {
            DB::transaction(function () use ($source, $target) {
                $this->loyaltyService->mergeMembers($source, $target, Auth::user());
            });

            return redirect()
                ->route('admin.members.show', $target)
                ->with('success', "Member {$source->name} ({$source->phone_normalized}) berhasil digabung ke akun {$target->name}.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
