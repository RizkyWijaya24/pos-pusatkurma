<?php

namespace App\Http\Controllers;

use App\Models\FixedExpense;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class FixedExpenseController extends Controller
{
    public const CACHE_KEY = 'owner_active_fixed_expenses';

    public function index()
    {
        $tableReady = Schema::hasTable('fixed_expenses');
        $expenses = $tableReady
            ? FixedExpense::orderByDesc('is_active')->orderByDesc('id')->get()
            : collect();

        $branches = DB::table('users')
            ->where('role', 'kasir')
            ->whereNotNull('branch')
            ->where('branch', '<>', '')
            ->select('branch')
            ->union(
                DB::table('transactions')
                    ->whereNotNull('branch')
                    ->where('branch', '<>', '')
                    ->select('branch')
            )
            ->pluck('branch')
            ->sort()
            ->values();

        $now = Carbon::now('Asia/Jakarta');
        $activeCount = $expenses->where('is_active', true)->count();
        $branchCount = max(1, $branches->count());

        $thisMonthSummary = FixedExpense::summarizeForRange(
            $expenses,
            $now->copy()->startOfMonth(),
            $now->copy()->endOfMonth(),
            null,
            $branchCount
        );
        $todaySummary = FixedExpense::summarizeForRange(
            $expenses,
            $now->copy()->startOfDay(),
            $now->copy()->endOfDay(),
            null,
            $branchCount
        );

        $operationalExpenses = Schema::hasTable('expenses')
            ? \App\Models\Expense::whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->orderByDesc('created_at')
                ->limit(100)
                ->get()
            : collect();
        $operationalTotalMonth = (float) $operationalExpenses->sum('amount');

        return view('owner.fixed-expenses', [
            'tableReady' => $tableReady,
            'operationalExpenses' => $operationalExpenses,
            'operationalTotalMonth' => $operationalTotalMonth,
            'expenses' => $expenses,
            'branches' => $branches,
            'categories' => FixedExpense::CATEGORIES,
            'billingCycles' => FixedExpense::BILLING_CYCLES,
            'activeCount' => $activeCount,
            'thisMonthTotal' => $thisMonthSummary['total'],
            'dailyEstimate' => $todaySummary['total'],
            'categoryBreakdown' => $thisMonthSummary['by_category'],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['branch'] = $this->normalizeBranch($validated['branch'] ?? null);
        $validated['created_by'] = auth()->id();
        $validated['is_active'] = true;

        $expense = FixedExpense::create($validated);
        $this->flushCache();

        return response()->json([
            'success' => true,
            'message' => 'Biaya tetap berhasil ditambahkan.',
            'expense' => $expense,
        ]);
    }

    public function update(Request $request, FixedExpense $fixedExpense): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['branch'] = $this->normalizeBranch($validated['branch'] ?? null);

        $fixedExpense->update($validated);
        $this->flushCache();

        return response()->json([
            'success' => true,
            'message' => 'Data biaya tetap berhasil diperbarui.',
            'expense' => $fixedExpense->fresh(),
        ]);
    }

    public function toggle(FixedExpense $fixedExpense): JsonResponse
    {
        $fixedExpense->update(['is_active' => !$fixedExpense->is_active]);
        $this->flushCache();

        return response()->json([
            'success' => true,
            'is_active' => $fixedExpense->is_active,
            'message' => $fixedExpense->is_active
                ? 'Biaya tetap diaktifkan kembali.'
                : 'Biaya tetap dinonaktifkan sementara.',
        ]);
    }

    public function destroy(FixedExpense $fixedExpense): JsonResponse
    {
        $fixedExpense->delete();
        $this->flushCache();

        return response()->json([
            'success' => true,
            'message' => 'Biaya tetap berhasil dihapus.',
        ]);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:160',
            'category' => ['required', 'string', Rule::in(FixedExpense::CATEGORIES)],
            'branch' => 'nullable|string|max:120',
            'allocation_mode' => 'required|in:split_even,center_only',
            'billing_cycle' => 'required|in:monthly,yearly,one_time',
            'amount' => 'required|integer|min:1',
            'effective_start' => 'required|date',
            'effective_end' => 'nullable|date|after_or_equal:effective_start',
            'notes' => 'nullable|string|max:1000',
        ]);
    }

    private function normalizeBranch(?string $branch): ?string
    {
        $clean = trim((string) $branch);
        return $clean === '' ? null : $clean;
    }

    private function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
