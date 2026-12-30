<?php

namespace App\Services;

use App\Models\LoyaltySetting;
use App\Models\Member;
use App\Models\MemberPointLedger;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MemberLoyaltyService
{
    /**
     * Normalize Indonesian WhatsApp phone number to canonical 628... format.
     */
    public function normalizePhone(?string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $raw) ?? '';
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0062')) {
            $digits = '62' . substr($digits, 4);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }

    public function isValidNormalizedPhone(string $normalized): bool
    {
        return (bool) preg_match('/^628[0-9]{7,13}$/', $normalized);
    }

    /**
     * Search active members across all branches by name, phone, or member/referral code.
     */
    public function searchMembers(string $query, int $limit = 12): Collection
    {
        if (!Schema::hasTable('members')) {
            return collect();
        }

        $q = trim($query);
        $normalized = $this->normalizePhone($q);
        $rawDigits = preg_replace('/[^0-9]/', '', $q) ?? '';

        return Member::active()
            ->when($q !== '', function ($builder) use ($q, $normalized, $rawDigits) {
                $builder->where(function ($sub) use ($q, $normalized, $rawDigits) {
                    $sub->where('name', 'LIKE', '%' . $q . '%')
                        ->orWhere('member_code', 'LIKE', '%' . $q . '%')
                        ->orWhere('referral_code', 'LIKE', '%' . $q . '%');

                    if ($normalized !== '') {
                        $sub->orWhere('phone_normalized', 'LIKE', '%' . $normalized . '%');
                    }
                    if ($rawDigits !== '' && strlen($rawDigits) >= 4) {
                        $sub->orWhere('phone_normalized', 'LIKE', '%' . $rawDigits . '%');
                    }
                });
            })
            ->orderByDesc('points_balance')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /**
     * Quick member registration at Cashier (under 10 seconds) or Admin panel.
     *
     * @throws \RuntimeException
     */
    public function registerMember(array $input, ?User $actor = null, ?string $branch = null, bool $allowResellerTier = false): Member
    {
        $name = trim((string) ($input['name'] ?? ''));
        $normalized = $this->normalizePhone($input['phone'] ?? '');

        if ($name === '') {
            throw new \RuntimeException('Nama member wajib diisi.');
        }
        if (!$this->isValidNormalizedPhone($normalized)) {
            throw new \RuntimeException('Nomor WhatsApp tidak valid. Gunakan nomor aktif seperti 0812... atau 62812...');
        }

        $existing = Member::withTrashed()->where('phone_normalized', $normalized)->first();
        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
                $existing->update([
                    'name' => $name,
                    'is_active' => true,
                ]);
                return $existing->fresh();
            }
            throw new \RuntimeException("Nomor WA {$normalized} sudah terdaftar atas nama {$existing->name} ({$existing->member_code}).");
        }

        $tier = ($allowResellerTier && ($input['tier'] ?? '') === Member::TIER_RESELLER)
            ? Member::TIER_RESELLER
            : Member::TIER_RETAIL;

        $referrerId = null;
        $refInput = trim((string) ($input['referral_code'] ?? ''));
        if ($refInput !== '') {
            $refDigits = $this->normalizePhone($refInput);
            $referrer = Member::active()
                ->where(function ($q) use ($refInput, $refDigits) {
                    $q->where('referral_code', strtoupper($refInput))
                      ->orWhere('member_code', strtoupper($refInput));
                    if ($refDigits !== '') {
                        $q->orWhere('phone_normalized', $refDigits);
                    }
                })
                ->first();
            if ($referrer) {
                $referrerId = $referrer->id;
            }
        }

        return DB::transaction(function () use ($name, $normalized, $tier, $referrerId, $branch, $actor, $input) {
            return Member::create([
                'member_code' => $this->generateUniqueCode('PKM-', 'member_code'),
                'name' => $name,
                'phone_normalized' => $normalized,
                'tier' => $tier,
                'referral_code' => $this->generateUniqueCode('REF', 'referral_code'),
                'referred_by_member_id' => $referrerId,
                'points_balance' => 0,
                'lifetime_points_earned' => 0,
                'registered_branch' => $branch ?: ($actor?->branch ?? 'Cabang Rumah'),
                'registered_by' => $actor?->id,
                'is_active' => true,
                'notes' => !empty($input['notes']) ? trim((string) $input['notes']) : null,
            ]);
        });
    }

    /**
     * Evaluate server-side pricing (retail / tier_qty / reseller), point eligibility, and redemption caps.
     */
    public function evaluateCheckout(
        array $requestItems,
        Collection $productsById,
        Collection $productsByName,
        ?Member $member,
        int $manualDiscount,
        int $requestedRedeemPoints,
        bool $hasAffiliate
    ): array {
        $settings = LoyaltySetting::current();
        $memberTier = ($member && $member->is_active) ? $member->tier : null;
        $excludedUnits = array_map(
            fn($u) => strtolower(trim((string) $u)),
            is_array($settings->exclude_wholesale_units) ? $settings->exclude_wholesale_units : ['dus', 'karton', 'bal']
        );

        $canEarnBase = $settings->is_active
            && $member !== null
            && $member->is_active
            && $member->isRetail()
            && (!$hasAffiliate || !$settings->exclude_affiliated_transactions);

        $evaluatedItems = [];
        $subtotal = 0;
        $totalCost = 0;
        $eligibleSubtotal = 0;

        foreach ($requestItems as $item) {
            $product = null;
            if (!empty($item['id']) && $productsById->has($item['id'])) {
                $product = $productsById->get($item['id']);
            } elseif (!empty($item['name']) && $productsByName->has($item['name'])) {
                $product = $productsByName->get($item['name']);
            }

            $qty = floatval($item['qty'] ?? 0);
            $isFreeGift = !empty($item['is_free_gift']);
            if ($product) {
                if ($isFreeGift) {
                    $unitPrice = 0;
                    $pricingMode = 'free_gift';
                    $costPrice = (int) $product->cost_price;
                    $unit = (string) ($item['price_unit'] ?? $product->price_unit);
                    $prodName = $product->name;
                    $productId = $product->id;
                    $productPointFlag = false;
                } else {
                    $resolved = $product->resolveUnitPrice($qty, $memberTier);
                    $unitPrice = $resolved['unit_price'];
                    $pricingMode = $resolved['pricing_mode'];
                    $costPrice = (int) $product->cost_price;
                    $unit = (string) ($item['price_unit'] ?? $product->price_unit);
                    $prodName = $product->name;
                    $productId = $product->id;
                    $productPointFlag = (bool) ($product->is_point_eligible ?? true);
                }
            } else {
                $unitPrice = $isFreeGift ? 0 : (int) round(floatval($item['price'] ?? 0));
                $pricingMode = $isFreeGift ? 'free_gift' : 'retail';
                $costPrice = 0;
                $unit = (string) ($item['price_unit'] ?? 'pcs');
                $prodName = (string) ($item['name'] ?? 'Item');
                $productId = null;
                $productPointFlag = false;
            }

            // Match Kasir POS rounding per line item (nearest Rp 500 step)
            $lineSubtotal = $isFreeGift ? 0 : (int) (round(($unitPrice * $qty) / 500) * 500);
            $lineCost = (int) round($costPrice * $qty);

            $unitLower = strtolower(trim($unit));
            $isItemPointEligible = !$isFreeGift
                && $canEarnBase
                && $productPointFlag
                && !in_array($unitLower, $excludedUnits, true)
                && (!$settings->exclude_tiered_price_items || $pricingMode === 'retail');

            if ($isItemPointEligible) {
                $eligibleSubtotal += $lineSubtotal;
            }

            $subtotal += $lineSubtotal;
            $totalCost += $lineCost;

            $evaluatedItems[] = [
                'product_id' => $productId,
                'product_name' => $prodName,
                'qty' => $qty,
                'unit' => $unit,
                'unit_price' => $unitPrice,
                'cost_price' => $costPrice,
                'pricing_mode' => $pricingMode,
                'is_point_eligible' => $isItemPointEligible,
                'is_free_gift' => $isFreeGift,
                'line_subtotal' => $lineSubtotal,
            ];
        }

        $clampedManualDiscount = max(0, min($manualDiscount, $subtotal));
        $afterManualDiscount = max(0, $subtotal - $clampedManualDiscount);

        // Evaluate point redemption
        $pointsRedeemed = 0;
        $pointsDiscount = 0;
        $pointValueIdr = max(1, (int) $settings->point_value_idr);

        if ($requestedRedeemPoints > 0) {
            if (!$settings->is_active) {
                throw new \RuntimeException('Program poin loyalty sedang dinonaktifkan.');
            }
            if (!$member || !$member->is_active) {
                throw new \RuntimeException('Pilih member aktif terlebih dahulu untuk menukar poin.');
            }
            if (!$member->isRetail()) {
                throw new \RuntimeException('Member Reseller menggunakan harga grosir dan tidak dapat menukar poin retail.');
            }
            if ($member->points_balance < (int) $settings->min_points_to_redeem) {
                throw new \RuntimeException('Minimal penukaran adalah ' . number_format($settings->min_points_to_redeem, 0, ',', '.') . ' poin.');
            }
            if ($requestedRedeemPoints > $member->points_balance) {
                throw new \RuntimeException('Saldo poin member tidak mencukupi (tersedia ' . number_format($member->points_balance, 0, ',', '.') . ' poin).');
            }

            $maxAllowedDiscount = (int) floor(($afterManualDiscount * (float) $settings->max_redeem_percent) / 100);
            $maxRedeemablePoints = (int) floor($maxAllowedDiscount / $pointValueIdr);
            $pointsRedeemed = min($requestedRedeemPoints, $member->points_balance, $maxRedeemablePoints);
            $pointsDiscount = min($afterManualDiscount, $pointsRedeemed * $pointValueIdr);
        }

        $finalTotal = max(0, $afterManualDiscount - $pointsDiscount);

        // Compute earned points ONLY on net paid portion of point-eligible retail items (anti-double-discount)
        $eligibleNetPaid = 0;
        if ($canEarnBase && $eligibleSubtotal > 0 && $finalTotal >= (int) $settings->min_transaction_for_earn) {
            if ($clampedManualDiscount > 0 && $settings->exclude_manual_discounted_bill) {
                $eligibleNetPaid = 0;
            } elseif ($subtotal > 0) {
                $eligibleShare = $eligibleSubtotal / $subtotal;
                $discountOffset = ($clampedManualDiscount + $pointsDiscount) * $eligibleShare;
                $eligibleNetPaid = max(0, (int) floor($eligibleSubtotal - $discountOffset));
            }
        }

        $pointsEarned = 0;
        if ($eligibleNetPaid > 0 && (float) $settings->earn_rate_percent > 0) {
            $rewardIdr = ($eligibleNetPaid * (float) $settings->earn_rate_percent) / 100;
            $pointsEarned = max(0, (int) floor($rewardIdr / $pointValueIdr));
        }

        $itemsSummary = collect($evaluatedItems)->map(function ($it) {
            if (!empty($it['is_free_gift'])) {
                return $it['product_name'] . ' [GRATIS] (' . $it['qty'] . ' ' . $it['unit'] . ' x 0)';
            }
            return $it['product_name'] . ' (' . $it['qty'] . ' ' . $it['unit'] . ' x ' . $it['unit_price'] . ')';
        })->join(', ');

        return [
            'items' => $evaluatedItems,
            'items_summary' => $itemsSummary,
            'subtotal' => $subtotal,
            'total_cost' => $totalCost,
            'manual_discount' => $clampedManualDiscount,
            'points_redeemed' => $pointsRedeemed,
            'points_discount' => $pointsDiscount,
            'final_total' => $finalTotal,
            'point_eligible_subtotal' => $eligibleNetPaid,
            'points_earned' => $pointsEarned,
            'member_tier_applied' => $memberTier,
            'settings' => $settings,
        ];
    }

    /**
     * Persist transaction_items and apply point redeem / earn mutably inside DB::transaction.
     */
    public function applyToTransaction(Transaction $trx, ?Member $member, array $eval, ?User $actor = null): void
    {
        if (Schema::hasTable('transaction_items')) {
            foreach ($eval['items'] as $it) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id' => $it['product_id'],
                    'product_name' => $it['product_name'],
                    'qty' => $it['qty'],
                    'unit' => $it['unit'],
                    'unit_price' => $it['unit_price'],
                    'cost_price' => $it['cost_price'],
                    'pricing_mode' => $it['pricing_mode'],
                    'is_point_eligible' => $it['is_point_eligible'],
                    'line_subtotal' => $it['line_subtotal'],
                ]);
            }
        }

        if (!$member || !Schema::hasTable('members') || !Schema::hasTable('member_point_ledgers')) {
            return;
        }

        /** @var Member $lockedMember */
        $lockedMember = Member::where('id', $member->id)->lockForUpdate()->firstOrFail();

        // 1. Apply Redeem first (even on DP, deducted immediately when bill is reduced by points)
        if ($eval['points_redeemed'] > 0) {
            if ($lockedMember->points_balance < $eval['points_redeemed']) {
                throw new \RuntimeException('Saldo poin berubah saat checkout berlangsung. Silakan muat ulang data member.');
            }

            $this->consumePointsFifo($lockedMember, (int) $eval['points_redeemed']);
            $lockedMember->points_balance -= (int) $eval['points_redeemed'];
            $lockedMember->save();

            MemberPointLedger::create([
                'member_id' => $lockedMember->id,
                'transaction_id' => $trx->id,
                'type' => MemberPointLedger::TYPE_REDEEM,
                'points' => -1 * (int) $eval['points_redeemed'],
                'remaining_points' => null,
                'balance_after' => $lockedMember->points_balance,
                'eligible_amount' => $eval['points_discount'],
                'expires_at' => null,
                'branch' => $trx->branch,
                'created_by' => $actor?->id,
                'description' => "Tukar poin pada transaksi #{$trx->transaction_code}",
            ]);
        }

        // 2. Apply Earn immediately if paid; defer if DP (unpaid)
        if ($trx->payment_status === 'paid' && $eval['points_earned'] > 0) {
            $this->creditEarnPoints($lockedMember, $trx, (int) $eval['points_earned'], (int) $eval['point_eligible_subtotal'], $eval['settings'], $actor);
            $this->grantFirstOrderReferralBonus($lockedMember, $trx, $eval['settings'], $actor);
        } elseif ($trx->payment_status === 'paid') {
            $this->grantFirstOrderReferralBonus($lockedMember, $trx, $eval['settings'], $actor);
        }
    }

    /**
     * Credit deferred points when a DP transaction reaches full payment ('paid').
     */
    public function creditDeferredDpEarn(Transaction $trx, ?User $actor = null): int
    {
        if (!$trx->member_id || $trx->payment_status !== 'paid') {
            return 0;
        }
        if (!Schema::hasTable('member_point_ledgers') || !Schema::hasTable('members')) {
            return 0;
        }

        // Guard idempotency: never double-credit the same transaction
        $alreadyCredited = MemberPointLedger::where('transaction_id', $trx->id)
            ->where('type', MemberPointLedger::TYPE_EARN)
            ->exists();
        if ($alreadyCredited) {
            return 0;
        }

        $eligibleNet = (int) ($trx->point_eligible_subtotal ?? 0);
        if ($eligibleNet <= 0) {
            return 0;
        }

        $settings = LoyaltySetting::current();
        if (!$settings->is_active) {
            return 0;
        }

        /** @var Member|null $lockedMember */
        $lockedMember = Member::where('id', $trx->member_id)->lockForUpdate()->first();
        if (!$lockedMember || !$lockedMember->is_active || !$lockedMember->isRetail()) {
            return 0;
        }

        $pointValueIdr = max(1, (int) $settings->point_value_idr);
        $points = max(0, (int) floor((($eligibleNet * (float) $settings->earn_rate_percent) / 100) / $pointValueIdr));
        if ($points <= 0) {
            $this->grantFirstOrderReferralBonus($lockedMember, $trx, $settings, $actor);
            return 0;
        }

        $trx->points_earned = $points;
        $trx->save();

        $this->creditEarnPoints($lockedMember, $trx, $points, $eligibleNet, $settings, $actor);
        $this->grantFirstOrderReferralBonus($lockedMember, $trx, $settings, $actor);

        return $points;
    }

    /**
     * Reverse any earned and redeemed points when a transaction is cancelled or deleted.
     */
    public function reverseTransactionLoyalty(Transaction $trx, string $reason, ?User $actor = null): void
    {
        if (!$trx->member_id || !Schema::hasTable('member_point_ledgers') || !Schema::hasTable('members')) {
            return;
        }

        /** @var Member|null $lockedMember */
        $lockedMember = Member::where('id', $trx->member_id)->lockForUpdate()->first();
        if (!$lockedMember) {
            return;
        }

        $earnedSum = (int) MemberPointLedger::where('transaction_id', $trx->id)
            ->where('type', MemberPointLedger::TYPE_EARN)
            ->sum('points');
        $alreadyVoidedEarn = MemberPointLedger::where('transaction_id', $trx->id)
            ->where('type', MemberPointLedger::TYPE_VOID_EARN)
            ->exists();

        if ($earnedSum > 0 && !$alreadyVoidedEarn) {
            // Zero out FIFO remaining_points on that transaction's earn row so expiry job never double-deducts
            MemberPointLedger::where('transaction_id', $trx->id)
                ->where('type', MemberPointLedger::TYPE_EARN)
                ->update(['remaining_points' => 0]);

            $lockedMember->points_balance -= $earnedSum;
            $lockedMember->save();

            MemberPointLedger::create([
                'member_id' => $lockedMember->id,
                'transaction_id' => $trx->id,
                'type' => MemberPointLedger::TYPE_VOID_EARN,
                'points' => -$earnedSum,
                'remaining_points' => null,
                'balance_after' => $lockedMember->points_balance,
                'eligible_amount' => 0,
                'expires_at' => null,
                'branch' => $trx->branch,
                'created_by' => $actor?->id,
                'description' => $reason,
            ]);
        }

        $redeemedSum = abs((int) MemberPointLedger::where('transaction_id', $trx->id)
            ->where('type', MemberPointLedger::TYPE_REDEEM)
            ->sum('points'));
        $alreadyVoidedRedeem = MemberPointLedger::where('transaction_id', $trx->id)
            ->where('type', MemberPointLedger::TYPE_VOID_REDEEM)
            ->exists();

        if ($redeemedSum > 0 && !$alreadyVoidedRedeem) {
            $settings = LoyaltySetting::current();
            $expiresAt = $this->computeExpiresAt($settings);

            $lockedMember->points_balance += $redeemedSum;
            $lockedMember->save();

            MemberPointLedger::create([
                'member_id' => $lockedMember->id,
                'transaction_id' => $trx->id,
                'type' => MemberPointLedger::TYPE_VOID_REDEEM,
                'points' => $redeemedSum,
                'remaining_points' => $redeemedSum,
                'balance_after' => $lockedMember->points_balance,
                'eligible_amount' => 0,
                'expires_at' => $expiresAt,
                'branch' => $trx->branch,
                'created_by' => $actor?->id,
                'description' => "Pengembalian poin tukar: {$reason}",
            ]);
        }
    }

    /**
     * Manual Admin/Owner point adjustment with immutable ledger entry.
     */
    public function adjustPoints(Member $member, int $deltaPoints, string $reason, ?User $actor = null): MemberPointLedger
    {
        if ($deltaPoints === 0) {
            throw new \RuntimeException('Perubahan poin tidak boleh 0.');
        }

        return DB::transaction(function () use ($member, $deltaPoints, $reason, $actor) {
            $locked = Member::where('id', $member->id)->lockForUpdate()->firstOrFail();

            if ($deltaPoints < 0) {
                $deduct = abs($deltaPoints);
                $this->consumePointsFifo($locked, $deduct);
            }

            $locked->points_balance += $deltaPoints;
            if ($deltaPoints > 0) {
                $locked->lifetime_points_earned += $deltaPoints;
            }
            $locked->save();

            $settings = LoyaltySetting::current();

            return MemberPointLedger::create([
                'member_id' => $locked->id,
                'transaction_id' => null,
                'type' => MemberPointLedger::TYPE_ADJUSTMENT,
                'points' => $deltaPoints,
                'remaining_points' => $deltaPoints > 0 ? $deltaPoints : null,
                'balance_after' => $locked->points_balance,
                'eligible_amount' => 0,
                'expires_at' => $deltaPoints > 0 ? $this->computeExpiresAt($settings) : null,
                'branch' => $actor?->branch ?? 'Pusat',
                'created_by' => $actor?->id,
                'description' => trim($reason) !== '' ? $reason : 'Penyesuaian poin manual oleh Admin/Owner',
            ]);
        });
    }

    /**
     * Expire overdue point batches (Phase 2 scheduler command).
     *
     * @return array{expired_batches:int, expired_points:int}
     */
    public function expireOverduePoints(?Carbon $asOf = null): array
    {
        if (!Schema::hasTable('member_point_ledgers') || !Schema::hasTable('members')) {
            return ['expired_batches' => 0, 'expired_points' => 0];
        }

        $now = $asOf ?? Carbon::now();
        $expiredBatches = 0;
        $expiredPointsTotal = 0;

        $overdueMemberIds = MemberPointLedger::whereIn('type', [
                MemberPointLedger::TYPE_EARN,
                MemberPointLedger::TYPE_REFERRAL_BONUS,
                MemberPointLedger::TYPE_VOID_REDEEM,
                MemberPointLedger::TYPE_ADJUSTMENT,
            ])
            ->where('remaining_points', '>', 0)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->distinct()
            ->pluck('member_id');

        foreach ($overdueMemberIds as $memberId) {
            DB::transaction(function () use ($memberId, $now, &$expiredBatches, &$expiredPointsTotal) {
                $lockedMember = Member::where('id', $memberId)->lockForUpdate()->first();
                if (!$lockedMember) {
                    return;
                }

                $batches = MemberPointLedger::where('member_id', $memberId)
                    ->where('remaining_points', '>', 0)
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', $now)
                    ->lockForUpdate()
                    ->get();

                $memberExpired = 0;
                foreach ($batches as $batch) {
                    $rem = (int) $batch->remaining_points;
                    if ($rem <= 0) {
                        continue;
                    }
                    $memberExpired += $rem;
                    $batch->remaining_points = 0;
                    $batch->save();
                    $expiredBatches++;
                }

                if ($memberExpired <= 0) {
                    return;
                }

                $deduct = min($memberExpired, max(0, (int) $lockedMember->points_balance));
                if ($deduct > 0) {
                    $lockedMember->points_balance -= $deduct;
                    $lockedMember->save();

                    MemberPointLedger::create([
                        'member_id' => $lockedMember->id,
                        'transaction_id' => null,
                        'type' => MemberPointLedger::TYPE_EXPIRE,
                        'points' => -$deduct,
                        'remaining_points' => null,
                        'balance_after' => $lockedMember->points_balance,
                        'eligible_amount' => 0,
                        'expires_at' => null,
                        'branch' => $lockedMember->registered_branch,
                        'created_by' => null,
                        'description' => "Poin kedaluwarsa otomatis per " . $now->translatedFormat('d M Y'),
                    ]);

                    $expiredPointsTotal += $deduct;
                }
            });
        }

        return [
            'expired_batches' => $expiredBatches,
            'expired_points' => $expiredPointsTotal,
        ];
    }

    /**
     * Merge duplicate member into primary target member (Admin/Owner utility).
     */
    public function mergeMembers(Member $source, Member $target, ?User $actor = null): Member
    {
        if ($source->id === $target->id) {
            throw new \RuntimeException('Member sumber dan tujuan tidak boleh sama.');
        }

        return DB::transaction(function () use ($source, $target, $actor) {
            $srcLocked = Member::where('id', $source->id)->lockForUpdate()->firstOrFail();
            $dstLocked = Member::where('id', $target->id)->lockForUpdate()->firstOrFail();

            $transferPoints = (int) $srcLocked->points_balance;

            Transaction::where('member_id', $srcLocked->id)->update(['member_id' => $dstLocked->id]);
            MemberPointLedger::where('member_id', $srcLocked->id)
                ->where('remaining_points', '>', 0)
                ->update(['remaining_points' => 0]);

            $dstLocked->points_balance += $transferPoints;
            $dstLocked->lifetime_points_earned += (int) $srcLocked->lifetime_points_earned;
            $dstLocked->save();

            if ($transferPoints !== 0) {
                $settings = LoyaltySetting::current();
                MemberPointLedger::create([
                    'member_id' => $dstLocked->id,
                    'transaction_id' => null,
                    'type' => MemberPointLedger::TYPE_ADJUSTMENT,
                    'points' => $transferPoints,
                    'remaining_points' => $transferPoints > 0 ? $transferPoints : null,
                    'balance_after' => $dstLocked->points_balance,
                    'eligible_amount' => 0,
                    'expires_at' => $transferPoints > 0 ? $this->computeExpiresAt($settings) : null,
                    'branch' => $actor?->branch ?? 'Pusat',
                    'created_by' => $actor?->id,
                    'description' => "Penggabungan saldo dari akun duplikat {$srcLocked->member_code} ({$srcLocked->phone_normalized})",
                ]);
            }

            $srcLocked->points_balance = 0;
            $srcLocked->is_active = false;
            $srcLocked->notes = trim(($srcLocked->notes ? $srcLocked->notes . "\n" : '') . "Digabungkan ke {$dstLocked->member_code}");
            $srcLocked->save();
            $srcLocked->delete();

            return $dstLocked->fresh();
        });
    }

    private function creditEarnPoints(
        Member $lockedMember,
        Transaction $trx,
        int $points,
        int $eligibleAmount,
        LoyaltySetting $settings,
        ?User $actor
    ): void {
        $expiresAt = $this->computeExpiresAt($settings);

        $lockedMember->points_balance += $points;
        $lockedMember->lifetime_points_earned += $points;
        $lockedMember->save();

        MemberPointLedger::create([
            'member_id' => $lockedMember->id,
            'transaction_id' => $trx->id,
            'type' => MemberPointLedger::TYPE_EARN,
            'points' => $points,
            'remaining_points' => $points,
            'balance_after' => $lockedMember->points_balance,
            'eligible_amount' => $eligibleAmount,
            'expires_at' => $expiresAt,
            'branch' => $trx->branch,
            'created_by' => $actor?->id,
            'description' => "Poin belanja #{$trx->transaction_code}",
        ]);
    }

    private function grantFirstOrderReferralBonus(Member $referredMember, Transaction $trx, LoyaltySetting $settings, ?User $actor): void
    {
        $bonus = (int) ($settings->referral_bonus_points ?? 0);
        if ($bonus <= 0 || !$referredMember->referred_by_member_id) {
            return;
        }

        // Only grant once for the referred member's first paid transaction
        $alreadyGranted = MemberPointLedger::where('type', MemberPointLedger::TYPE_REFERRAL_BONUS)
            ->where('description', 'LIKE', '%[' . $referredMember->member_code . ']%')
            ->exists();
        if ($alreadyGranted) {
            return;
        }

        $referrer = Member::where('id', $referredMember->referred_by_member_id)->lockForUpdate()->first();
        if (!$referrer || !$referrer->is_active) {
            return;
        }

        $referrer->points_balance += $bonus;
        $referrer->lifetime_points_earned += $bonus;
        $referrer->save();

        MemberPointLedger::create([
            'member_id' => $referrer->id,
            'transaction_id' => $trx->id,
            'type' => MemberPointLedger::TYPE_REFERRAL_BONUS,
            'points' => $bonus,
            'remaining_points' => $bonus,
            'balance_after' => $referrer->points_balance,
            'eligible_amount' => 0,
            'expires_at' => $this->computeExpiresAt($settings),
            'branch' => $trx->branch,
            'created_by' => $actor?->id,
            'description' => "Bonus referral ajak member [{$referredMember->member_code}] {$referredMember->name}",
        ]);
    }

    private function consumePointsFifo(Member $lockedMember, int $pointsToConsume): void
    {
        if ($pointsToConsume <= 0) {
            return;
        }

        $batches = MemberPointLedger::where('member_id', $lockedMember->id)
            ->where('remaining_points', '>', 0)
            ->orderByRaw('CASE WHEN expires_at IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('expires_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $left = $pointsToConsume;
        foreach ($batches as $batch) {
            if ($left <= 0) {
                break;
            }
            $avail = (int) $batch->remaining_points;
            $take = min($avail, $left);
            $batch->remaining_points = $avail - $take;
            $batch->save();
            $left -= $take;
        }
    }

    private function computeExpiresAt(LoyaltySetting $settings): ?Carbon
    {
        if ($settings->expiry_mode === 'never') {
            return null;
        }

        if ($settings->expiry_mode === 'annual_syawal' && $settings->syawal_expiry_date) {
            $cutoff = $settings->syawal_expiry_date->copy()->endOfDay();
            if ($cutoff->lte(Carbon::now())) {
                $cutoff->addYear();
            }
            return $cutoff;
        }

        $months = max(1, (int) ($settings->expiry_months ?? 12));
        return Carbon::now()->addMonths($months)->endOfDay();
    }

    private function generateUniqueCode(string $prefix, string $column): string
    {
        do {
            $code = $prefix . strtoupper(Str::random(6));
        } while (Member::withTrashed()->where($column, $code)->exists());

        return $code;
    }
}
