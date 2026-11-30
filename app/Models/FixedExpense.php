<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class FixedExpense extends Model
{
    public const CATEGORIES = [
        'Sewa & Gedung',
        'Gaji & Tunjangan',
        'Utilitas (Listrik/Air/Internet)',
        'Operasional & Packing',
        'Pajak & Perizinan',
        'Lainnya',
    ];

    public const BILLING_CYCLES = [
        'monthly' => 'Bulanan (Rutin Tiap Bulan)',
        'yearly' => 'Tahunan (Dibagi Prorata/Bulan)',
        'one_time' => 'Sekali Bayar (Khusus Bulan Mulai)',
    ];

    protected $fillable = [
        'name',
        'category',
        'branch',
        'allocation_mode',
        'billing_cycle',
        'amount',
        'effective_start',
        'effective_end',
        'is_active',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'effective_start' => 'date',
            'effective_end' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Monthly equivalent rate for quick UI preview.
     */
    public function getMonthlyEquivalentAttribute(): float
    {
        if ($this->billing_cycle === 'yearly') {
            return (float) $this->amount / 12;
        }
        return (float) $this->amount;
    }

    /**
     * Calculate prorated fixed overhead amount for a single FixedExpense over a date range and optional branch.
     */
    public function proratedAmountForRange(Carbon $rangeStart, Carbon $rangeEnd, ?string $selectedBranch = null, int $activeBranchCount = 1): float
    {
        if (!$this->is_active || $this->amount <= 0 || !$this->effective_start) {
            return 0.0;
        }

        // Branch allocation factor
        $branchFactor = $this->resolveBranchFactor($selectedBranch, $activeBranchCount);
        if ($branchFactor <= 0.0) {
            return 0.0;
        }

        $rStart = $rangeStart->copy()->startOfDay();
        $rEnd = $rangeEnd->copy()->startOfDay();
        if ($rEnd->lt($rStart)) {
            return 0.0;
        }

        $eStart = $this->effective_start->copy()->startOfDay();
        $eEnd = $this->effective_end ? $this->effective_end->copy()->startOfDay() : null;

        // Overlap dates
        $overlapStart = $rStart->gt($eStart) ? $rStart->copy() : $eStart->copy();
        $overlapEnd = ($eEnd && $rEnd->gt($eEnd)) ? $eEnd->copy() : $rEnd->copy();

        if ($overlapEnd->lt($overlapStart)) {
            return 0.0;
        }

        // Determine monthly equivalent base rate
        $baseMonthly = match ($this->billing_cycle) {
            'yearly' => (float) $this->amount / 12,
            default => (float) $this->amount,
        };

        $oneTimeMonthKey = $this->billing_cycle === 'one_time' ? $eStart->format('Y-m') : null;

        $total = 0.0;
        $cursor = $overlapStart->copy()->startOfMonth();
        $lastMonth = $overlapEnd->copy()->startOfMonth();

        while ($cursor->lte($lastMonth)) {
            $monthKey = $cursor->format('Y-m');
            if ($oneTimeMonthKey !== null && $monthKey !== $oneTimeMonthKey) {
                $cursor->addMonth();
                continue;
            }

            $monthStart = $cursor->copy()->startOfMonth();
            $monthEnd = $cursor->copy()->endOfMonth()->startOfDay();

            $segStart = $overlapStart->gt($monthStart) ? $overlapStart : $monthStart;
            $segEnd = $overlapEnd->lt($monthEnd) ? $overlapEnd : $monthEnd;

            if ($segEnd->gte($segStart)) {
                $daysCovered = $segStart->diffInDays($segEnd) + 1;
                $daysInMonth = $cursor->daysInMonth;
                $total += $baseMonthly * ($daysCovered / $daysInMonth);
            }

            $cursor->addMonth();
        }

        return $total * $branchFactor;
    }

    public function resolveBranchFactor(?string $selectedBranch, int $activeBranchCount = 1): float
    {
        $cleanSelected = trim((string) $selectedBranch);
        $itemBranch = trim((string) $this->branch);

        if ($cleanSelected === '') {
            return 1.0;
        }

        if ($itemBranch !== '') {
            return strcasecmp($itemBranch, $cleanSelected) === 0 ? 1.0 : 0.0;
        }

        // Shared Pusat / Semua Cabang item
        if (($this->allocation_mode ?? 'split_even') === 'split_even') {
            return 1.0 / max(1, $activeBranchCount);
        }

        return 0.0;
    }

    /**
     * Aggregate total + category/item breakdown across a collection of active FixedExpenses.
     *
     * @return array{total:float, by_category:array<string,float>, items:array<int,array<string,mixed>>, active_count:int}
     */
    public static function summarizeForRange(
        Collection $fixedExpenses,
        Carbon $rangeStart,
        Carbon $rangeEnd,
        ?string $selectedBranch = null,
        int $activeBranchCount = 1
    ): array {
        $total = 0.0;
        $byCategory = [];
        $items = [];

        foreach ($fixedExpenses as $fe) {
            if (!$fe->is_active) {
                continue;
            }
            $prorated = $fe->proratedAmountForRange($rangeStart, $rangeEnd, $selectedBranch, $activeBranchCount);
            if ($prorated <= 0.0) {
                continue;
            }
            $total += $prorated;
            $cat = $fe->category ?: 'Lainnya';
            $byCategory[$cat] = ($byCategory[$cat] ?? 0.0) + $prorated;
            $items[] = [
                'id' => $fe->id,
                'name' => $fe->name,
                'category' => $cat,
                'branch' => $fe->branch ?: 'Pusat / Semua Cabang',
                'billing_cycle' => $fe->billing_cycle,
                'full_amount' => (int) $fe->amount,
                'prorated_amount' => round($prorated),
            ];
        }

        arsort($byCategory);

        return [
            'total' => round($total),
            'by_category' => array_map(fn($v) => round($v), $byCategory),
            'items' => $items,
            'active_count' => $fixedExpenses->where('is_active', true)->count(),
        ];
    }
}
