<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\Promo;
use App\Support\PosCache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PromoService
{
    /**
     * Ambil daftar promo otomatis (tanpa kode kupon) yang sedang aktif, di-cache di File Cache.
     */
    public function getActiveAutoPromos(string $channel = 'both', ?string $branch = null): Collection
    {
        try {
            if (!Schema::hasTable('promos')) {
                return collect();
            }

            $version = PosCache::productsVersion();
            $allAuto = Cache::store('file')->remember("active_auto_promos_v2_{$version}", 3600, function () {
                return Promo::with('products:id,sku,name,selling_price,cost_price,price_unit,stock,is_active')
                    ->where('is_active', true)
                    ->whereNull('code')
                    ->orderByDesc('id')
                    ->get();
            });

            return $allAuto->filter(fn (Promo $promo) => $promo->isCurrentlyActive($channel, $branch))->values();
        } catch (\Throwable) {
            return collect();
        }
    }

    /**
     * Cari promo otomatis terbaik untuk 1 produk.
     */
    public function resolveProductPromo(Product $product, Collection $activePromos, bool $isWholesale = false): ?array
    {
        $basePrice = (int) $product->selling_price;
        if ($basePrice <= 0 || $activePromos->isEmpty()) {
            return null;
        }

        $best = null;
        $bestSavingScore = 0;

        foreach ($activePromos as $promo) {
            if ($promo->discount_type === 'free_gift') {
                continue;
            }
            if ($isWholesale && $promo->exclude_wholesale) {
                continue;
            }
            if (!$this->promoMatchesProduct($promo, $product)) {
                continue;
            }

            if ($promo->discount_type === 'buy_x_get_y') {
                // Buy X Get Y hanya untuk produk satuan (bukan gram)
                if ($product->price_unit === 'gram') {
                    continue;
                }
                $buy = max(1, (int) ($promo->buy_qty ?? 2));
                $get = max(1, (int) ($promo->get_qty ?? 1));
                $savingScore = (int) round(($basePrice * $get) / ($buy + $get));
                $promoPrice = $basePrice;
            } elseif ($promo->discount_type === 'percent') {
                $disc = (int) round($basePrice * $promo->discount_value / 100);
                if ($promo->max_discount && $promo->max_discount > 0) {
                    $disc = min($disc, (int) $promo->max_discount);
                }
                $disc = min($disc, $basePrice);
                $savingScore = $disc;
                $promoPrice = max(0, $basePrice - $disc);
            } else {
                $disc = min((int) $promo->discount_value, $basePrice);
                $savingScore = $disc;
                $promoPrice = max(0, $basePrice - $disc);
            }

            if ($savingScore > $bestSavingScore) {
                $bestSavingScore = $savingScore;
                $best = [
                    'id' => $promo->id,
                    'name' => $promo->name,
                    'badge' => $promo->getBadgeLabel(),
                    'discount_type' => $promo->discount_type,
                    'discount_value' => (int) $promo->discount_value,
                    'max_discount' => $promo->max_discount ? (int) $promo->max_discount : null,
                    'buy_qty' => $promo->buy_qty ? (int) $promo->buy_qty : null,
                    'get_qty' => $promo->get_qty ? (int) $promo->get_qty : null,
                    'promo_price' => $promoPrice,
                    'exclude_wholesale' => (bool) $promo->exclude_wholesale,
                    'exclude_loyalty_points' => (bool) $promo->exclude_loyalty_points,
                ];
            }
        }

        return $best;
    }

    /**
     * Hitung nominal diskon untuk 1 baris item (mendukung percent, fixed, dan buy_x_get_y).
     */
    public function calculateItemDiscount(array $promoData, float $qty, int $unitPrice): int
    {
        if ($qty <= 0 || $unitPrice <= 0) {
            return 0;
        }

        $type = $promoData['discount_type'] ?? 'percent';
        if ($type === 'buy_x_get_y') {
            $buy = max(1, (int) ($promoData['buy_qty'] ?? 2));
            $get = max(1, (int) ($promoData['get_qty'] ?? 1));
            $bundleSize = $buy + $get;
            $freeSets = (int) floor($qty / $bundleSize);
            return $freeSets * $get * $unitPrice;
        }

        if ($type === 'percent') {
            $perUnitDisc = (int) round($unitPrice * ((int) ($promoData['discount_value'] ?? 0)) / 100);
            if (!empty($promoData['max_discount'])) {
                $perUnitDisc = min($perUnitDisc, (int) $promoData['max_discount']);
            }
            $perUnitDisc = min($perUnitDisc, $unitPrice);
            return (int) round($perUnitDisc * $qty);
        }

        $perUnitDisc = min((int) ($promoData['discount_value'] ?? 0), $unitPrice);
        return (int) round($perUnitDisc * $qty);
    }

    /**
     * Validasi kode kupon untuk POS Kasir atau /shop.
     */
    public function validateCoupon(string $rawCode, int $subtotal, string $channel = 'both', ?string $branch = null): array
    {
        $code = strtoupper(trim($rawCode));
        if ($code === '') {
            return ['valid' => false, 'message' => 'Masukkan kode promo terlebih dahulu.'];
        }

        if (Schema::hasTable('promos')) {
            $promo = Promo::where('code', $code)->first();
            if ($promo) {
                if (!$promo->isCurrentlyActive($channel, $branch)) {
                    return ['valid' => false, 'message' => 'Kode promo tidak aktif, kedaluwarsa, atau kuota habis.'];
                }
                if ($subtotal < $promo->min_purchase) {
                    return [
                        'valid' => false,
                        'message' => 'Minimal belanja Rp ' . number_format($promo->min_purchase, 0, ',', '.') . ' untuk kode ini.',
                    ];
                }

                $discount = 0;
                if ($promo->discount_type === 'percent') {
                    $discount = (int) round($subtotal * $promo->discount_value / 100);
                    if ($promo->max_discount && $promo->max_discount > 0) {
                        $discount = min($discount, (int) $promo->max_discount);
                    }
                    $discount = min($discount, $subtotal);
                } elseif ($promo->discount_type === 'fixed') {
                    $discount = min((int) $promo->discount_value, $subtotal);
                }

                return [
                    'valid' => true,
                    'source' => 'promo',
                    'promo_id' => $promo->id,
                    'code' => $promo->code,
                    'name' => $promo->name,
                    'discount_type' => $promo->discount_type,
                    'discount_value' => (int) $promo->discount_value,
                    'max_discount' => $promo->max_discount ? (int) $promo->max_discount : null,
                    'min_purchase' => (int) $promo->min_purchase,
                    'discount' => $discount,
                    'exclude_loyalty_points' => (bool) $promo->exclude_loyalty_points,
                    'message' => "Promo {$promo->name} berhasil diterapkan.",
                ];
            }
        }

        // Fallback ke tabel coupons legacy jika masih ada
        if (Schema::hasTable('coupons')) {
            $coupon = Coupon::where('code', $code)->first();
            if ($coupon && $coupon->isValid($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal, 0);
                return [
                    'valid' => true,
                    'source' => 'coupon',
                    'promo_id' => null,
                    'code' => $coupon->code,
                    'name' => $coupon->description ?: $coupon->code,
                    'discount_type' => $coupon->type,
                    'discount_value' => (int) $coupon->value,
                    'max_discount' => $coupon->max_discount ? (int) $coupon->max_discount : null,
                    'min_purchase' => (int) $coupon->min_order,
                    'discount' => $discount,
                    'exclude_loyalty_points' => true,
                    'message' => "Kupon {$coupon->code} berhasil diterapkan.",
                ];
            }
        }

        return ['valid' => false, 'message' => 'Kode promo tidak ditemukan atau sudah tidak berlaku.'];
    }

    /**
     * Ambil daftar promo Hadiah Produk Gratis (min. belanja) yang aktif untuk POS / Shop.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getActiveFreeGiftPromos(string $channel = 'pos', ?string $branch = null): array
    {
        $activeAuto = $this->getActiveAutoPromos($channel, $branch);
        if ($activeAuto->isEmpty()) {
            return [];
        }

        return $activeAuto
            ->filter(fn (Promo $p) => $p->discount_type === 'free_gift')
            ->map(function (Promo $promo) {
                $giftProducts = $promo->products
                    ->filter(fn ($gp) => (bool) ($gp->is_active ?? true))
                    ->map(fn ($gp) => [
                        'id' => (int) $gp->id,
                        'sku' => (string) ($gp->sku ?? ''),
                        'name' => (string) $gp->name,
                        'price_unit' => (string) ($gp->price_unit ?? 'pcs'),
                        'normal_price' => (int) $gp->selling_price,
                    ])
                    ->values()
                    ->all();

                if (empty($giftProducts)) {
                    return null;
                }

                return [
                    'id' => (int) $promo->id,
                    'name' => (string) $promo->name,
                    'min_purchase' => max(0, (int) $promo->min_purchase),
                    'gift_qty' => max(1, (int) ($promo->get_qty ?: 1)),
                    'allow_multiple' => (bool) ($promo->gift_allow_multiple ?? false),
                    'exclude_wholesale' => (bool) $promo->exclude_wholesale,
                    'gift_products' => $giftProducts,
                ];
            })
            ->filter()
            ->sortBy('min_purchase')
            ->values()
            ->all();
    }

    /**
     * Validasi server-side seluruh item hadiah gratis (is_free_gift) pada checkout POS.
     * Mengembalikan daftar promo_id yang benar-benar terpakai, atau melempar RuntimeException jika syarat tidak terpenuhi.
     *
     * @return array<int, int> Promo IDs yang digunakan pada transaksi ini
     * @throws \RuntimeException
     */
    public function validateFreeGiftItems(
        array $requestItems,
        int $paidSubtotal,
        string $channel = 'pos',
        ?string $branch = null,
        bool $isWholesale = false
    ): array {
        $giftItems = array_values(array_filter($requestItems, fn ($it) => !empty($it['is_free_gift'])));
        if (empty($giftItems)) {
            return [];
        }

        $activeFreePromos = $this->getActiveAutoPromos($channel, $branch)
            ->filter(fn (Promo $p) => $p->discount_type === 'free_gift')
            ->keyBy('id');

        $claimedQtyByPromo = [];

        foreach ($giftItems as $item) {
            $promoId = (int) ($item['gift_promo_id'] ?? 0);
            $productId = (int) ($item['id'] ?? 0);
            $qty = (float) ($item['qty'] ?? 0);

            if ($qty <= 0) {
                continue;
            }

            /** @var Promo|null $promo */
            $promo = $activeFreePromos->get($promoId);
            if (!$promo) {
                throw new \RuntimeException('Promo hadiah gratis sudah tidak aktif atau tidak berlaku di cabang ini.');
            }

            if ($isWholesale && $promo->exclude_wholesale) {
                throw new \RuntimeException('Promo hadiah gratis "' . $promo->name . '" tidak berlaku untuk transaksi reseller/grosir.');
            }

            $minPurchase = max(0, (int) $promo->min_purchase);
            if ($paidSubtotal < $minPurchase) {
                throw new \RuntimeException(
                    'Belanja belum memenuhi minimal Rp ' . number_format($minPurchase, 0, ',', '.')
                    . ' untuk hadiah gratis "' . $promo->name . '".'
                );
            }

            if (!$promo->products->contains('id', $productId)) {
                throw new \RuntimeException('Produk "' . ($item['name'] ?? 'Item') . '" tidak termasuk daftar hadiah promo "' . $promo->name . '".');
            }

            $claimedQtyByPromo[$promoId] = ($claimedQtyByPromo[$promoId] ?? 0.0) + $qty;
        }

        foreach ($claimedQtyByPromo as $promoId => $totalClaimedQty) {
            /** @var Promo $promo */
            $promo = $activeFreePromos->get($promoId);
            $baseGiftQty = max(1, (int) ($promo->get_qty ?: 1));
            $minPurchase = max(0, (int) $promo->min_purchase);
            $multiplier = ($promo->gift_allow_multiple && $minPurchase > 0)
                ? max(1, (int) floor($paidSubtotal / $minPurchase))
                : 1;
            $maxAllowedQty = $baseGiftQty * $multiplier;

            if ($totalClaimedQty > $maxAllowedQty + 0.0001) {
                throw new \RuntimeException(
                    'Jumlah hadiah gratis untuk promo "' . $promo->name . '" melebihi batas maksimal (' . $maxAllowedQty . ').'
                );
            }
        }

        return array_keys($claimedQtyByPromo);
    }

    /**
     * Tambah used_count untuk daftar ID promo (misal promo hadiah gratis yang berhasil diklaim).
     *
     * @param array<int, int> $promoIds
     */
    public function incrementUsageByIds(array $promoIds): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $promoIds))));
        if (empty($ids) || !Schema::hasTable('promos')) {
            return;
        }
        Promo::whereIn('id', $ids)->increment('used_count');
    }

    public function incrementUsageByCode(?string $code): void
    {
        if (!$code) {
            return;
        }
        $normalized = strtoupper(trim($code));
        if (Schema::hasTable('promos')) {
            $promo = Promo::where('code', $normalized)->first();
            if ($promo) {
                $promo->increment('used_count');
                return;
            }
        }
        if (Schema::hasTable('coupons')) {
            $coupon = Coupon::where('code', $normalized)->first();
            if ($coupon) {
                $coupon->increment('used_count');
            }
        }
    }

    private function promoMatchesProduct(Promo $promo, Product $product): bool
    {
        if ($promo->target_type === 'all') {
            return true;
        }
        if ($promo->target_type === 'category') {
            return $promo->target_category !== null
                && strcasecmp((string) $product->category, (string) $promo->target_category) === 0;
        }
        if ($promo->target_type === 'product') {
            return $promo->products->contains('id', $product->id);
        }
        return false;
    }
}
