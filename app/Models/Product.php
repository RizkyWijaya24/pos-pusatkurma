<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * Kategori internal/non-promosi yang tidak boleh tampil di katalog publik /shop & sitemap.
     * Kategori yang bersifat promosi (promo, hadiah, hampers, paket, dll.) tetap diizinkan selama selling_price > 0.
     */
    public const INTERNAL_EXCLUDED_CATEGORIES = [
        'internal',
        'operasional',
        'atk',
        'inventaris',
        'sample internal',
    ];

    private static ?bool $hasSlugColCache = null;

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'category',
        'cost_price',
        'selling_price',
        'reseller_price',
        'price_unit',
        'image_path',
        'stock',
        'price_tiers',
        'weight_grams',
        'is_bundle',
        'is_active_in_shop',
        'is_active',
        'is_point_eligible',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stock' => 'float',
            'cost_price' => 'integer',
            'selling_price' => 'integer',
            'reseller_price' => 'integer',
            'price_tiers' => 'array',
            'is_bundle' => 'boolean',
            'is_active_in_shop' => 'boolean',
            'is_active' => 'boolean',
            'is_point_eligible' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(static function (self $product): void {
            if (!self::hasSlugColumn()) {
                return;
            }
            if (blank($product->slug) && filled($product->name)) {
                $product->slug = self::generateUniqueSlug((string) $product->name, $product->exists ? (int) $product->id : null);
            }
        });

        $flush = static fn () => \App\Support\PosCache::flushProducts();
        static::saved($flush);
        static::deleted($flush);

        static::created(static fn (self $product) => ProductActivityLog::recordCreated($product));
        static::updated(static fn (self $product) => ProductActivityLog::recordUpdated($product));
        static::deleting(static fn (self $product) => ProductActivityLog::recordDeleted($product));
    }

    public static function hasSlugColumn(): bool
    {
        if (self::$hasSlugColCache === null) {
            try {
                self::$hasSlugColCache = Schema::hasColumn('products', 'slug');
            } catch (\Throwable) {
                self::$hasSlugColCache = false;
            }
        }
        return self::$hasSlugColCache;
    }

    public static function resetSlugColumnCache(): void
    {
        self::$hasSlugColCache = null;
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 175, '');
        if ($base === '') {
            $base = 'produk-' . ($ignoreId ?: Str::lower(Str::random(6)));
        }

        $slug = $base;
        $counter = 2;
        while (
            self::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Scope query untuk hanya mengambil produk aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ketat untuk katalog publik /shop & sitemap.xml:
     * - Aktif & dicentang tampil di shop
     * - Harga jual eceran > 0 (memblokir produk draft/bonus internal Rp 0)
     * - Bukan kategori internal operasional (tetap menyisakan kategori promosi)
     */
    public function scopePublicCatalog($query)
    {
        $excluded = self::INTERNAL_EXCLUDED_CATEGORIES;
        $placeholders = implode(', ', array_fill(0, count($excluded), '?'));

        return $query
            ->where('is_active', true)
            ->where('is_active_in_shop', true)
            ->where('selling_price', '>', 0)
            ->where(function ($q) use ($placeholders, $excluded) {
                $q->whereNull('category')
                    ->orWhereRaw("LOWER(TRIM(category)) NOT IN ({$placeholders})", $excluded);
            });
    }

    public function isPublicCatalogEligible(): bool
    {
        if (!$this->is_active || !$this->is_active_in_shop || (int) $this->selling_price <= 0) {
            return false;
        }
        $cat = strtolower(trim((string) ($this->category ?? '')));
        return $cat === '' || !in_array($cat, self::INTERNAL_EXCLUDED_CATEGORIES, true);
    }

    public function getShopUrlAttribute(): string
    {
        $identifier = filled($this->slug) ? $this->slug : (string) $this->id;
        return '/shop/produk/' . rawurlencode($identifier);
    }

    // ═══════════════════════════════════════════════════════
    // RELATIONSHIPS
    // ═══════════════════════════════════════════════════════

    /** Item penyusun paket bundling (jika is_bundle = true) */
    public function bundleItems()
    {
        return $this->hasMany(BundleItem::class, 'bundle_id');
    }

    /** Stok produk ini di semua lokasi */
    public function productStocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    /** Log mutasi stok produk ini */
    public function stockLogs()
    {
        return $this->hasMany(StockAdjustmentLog::class);
    }

    /** Hubungan konversi dari produk bulk ini ke eceran/repack */
    public function conversions()
    {
        return $this->hasMany(ProductConversion::class, 'source_product_id');
    }

    /** Hubungan konversi di mana produk ini merupakan target eceran/repack */
    public function targetConversions()
    {
        return $this->hasMany(ProductConversion::class, 'target_product_id');
    }

    /** Ulasan produk yang sudah disetujui */
    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    /** Log repack di mana produk ini menjadi bahan baku */
    public function repackLogs()
    {
        return $this->hasMany(RepackLog::class, 'source_product_id');
    }

    // ═══════════════════════════════════════════════════════
    // ACCESSORS
    // ═══════════════════════════════════════════════════════

    /**
     * Ambil harga modal. Jika bundling dan nilainya kosong/0,
     * hitung otomatis dari penjumlahan harga modal komponen.
     */
    public function getCostPriceAttribute($value): int
    {
        if ($this->is_bundle && ($value === null || $value == 0)) {
            $this->loadMissing('bundleItems.product');
            return (int) $this->bundleItems->sum(function ($item) {
                return $item->product->cost_price * $item->quantity;
            });
        }
        return (int) $value;
    }

    /**
     * Ambil total stok. Perilaku bergantung pada apakah relasi productStocks sudah di-load:
     * - Jika productStocks di-load (eager) → return SUM dari semua cabang (akurat & real-time)
     * - Jika bundle → hitung virtual stok dari komponen di semua lokasi aktif
     * - Fallback → kembalikan kolom stock legacy (untuk kompatibilitas mundur)
     */
    public function getStockAttribute($value)
    {
        if ($this->is_bundle) {
            $locations = StockLocation::where('is_active', true)->get();
            $total = 0.0;
            foreach ($locations as $loc) {
                $total += $this->getStockAtLocation($loc->id);
            }
            return $total;
        }

        // Jika relasi productStocks sudah di-eager-load, gunakan total dari semua cabang
        // Ini dipakai di Admin Dashboard agar stok yang tampil = total semua lokasi
        if ($this->relationLoaded('productStocks')) {
            return (float) $this->productStocks->sum('stock');
        }

        // Fallback ke kolom legacy products.stock (untuk endpoint yang tidak load productStocks)
        return $value;
    }

    // ═══════════════════════════════════════════════════════
    // STOCK HELPERS
    // ═══════════════════════════════════════════════════════

    /**
     * Ambil stok produk di lokasi tertentu.
     *
     * @param int $locationId
     * @return float
     */
    public function getStockAtLocation(int $locationId): float
    {
        if ($this->is_bundle) {
            $this->loadMissing('bundleItems.product.productStocks');
            if ($this->bundleItems->isEmpty()) {
                return 0.0;
            }

            // Cari nilai minimum dari (stok_komponen / qty_komponen_dalam_bundle)
            $virtualStocks = $this->bundleItems->map(function ($item) use ($locationId) {
                $componentStock = $item->product->getStockAtLocation($locationId);
                return floor($componentStock / $item->quantity);
            });

            return (float) $virtualStocks->min();
        }

        $ps = $this->productStocks()->where('location_id', $locationId)->first();
        if ($ps) {
            return (float) $ps->stock;
        }

        // Fallback: Jika tidak ada data di product_stocks sama sekali untuk produk ini,
        // kembalikan nilai kolom stock legacy pada lokasi utama (gudang/default).
        $hasAnyStockRecord = $this->productStocks()->exists();

        if (!$hasAnyStockRecord) {
            $mainLocation = StockLocation::gudang()->first() ?? StockLocation::first();
            if ($mainLocation && $mainLocation->id === $locationId) {
                return (float) $this->getRawOriginal('stock');
            }
        }

        return 0.0;
    }

    /**
     * Hitung total stok dari semua lokasi (agregat).
     *
     * @return float
     */
    public function getTotalStock(): float
    {
        return (float) $this->productStocks()->sum('stock');
    }

    // ═══════════════════════════════════════════════════════
    // PRICING
    // ═══════════════════════════════════════════════════════

    /**
     * Get the active price based on the purchased quantity.
     * If tiered pricing is empty or invalid, defaults to selling_price.
     *
     * @param float $qty
     * @return int
     */
    public function getPriceForQuantity($qty): int
    {
        if (!empty($this->price_tiers) && is_array($this->price_tiers)) {
            foreach ($this->price_tiers as $tier) {
                $min = isset($tier['min_qty']) && $tier['min_qty'] !== '' ? floatval($tier['min_qty']) : 0;
                $max = isset($tier['max_qty']) && $tier['max_qty'] !== '' ? floatval($tier['max_qty']) : INF;
                if ($qty >= $min && $qty <= $max) {
                    return intval($tier['price']);
                }
            }
        }
        return intval($this->selling_price);
    }

    /**
     * Resolve authoritative unit price and pricing mode ('retail', 'tier_qty', or 'reseller').
     *
     * @return array{unit_price:int, pricing_mode:string}
     */
    public function resolveUnitPrice(float $qty, ?string $memberTier = null): array
    {
        if ($memberTier === Member::TIER_RESELLER && $this->reseller_price !== null && $this->reseller_price > 0) {
            return [
                'unit_price' => (int) $this->reseller_price,
                'pricing_mode' => 'reseller',
            ];
        }

        if (!empty($this->price_tiers) && is_array($this->price_tiers)) {
            foreach ($this->price_tiers as $tier) {
                $min = isset($tier['min_qty']) && $tier['min_qty'] !== '' ? floatval($tier['min_qty']) : 0;
                $max = isset($tier['max_qty']) && $tier['max_qty'] !== '' ? floatval($tier['max_qty']) : INF;
                if ($qty >= $min && $qty <= $max) {
                    $tierPrice = (int) $tier['price'];
                    // If reseller without dedicated reseller_price hits a tier, mark as tier_qty; if reseller with no tier, still retail price.
                    return [
                        'unit_price' => $tierPrice,
                        'pricing_mode' => $tierPrice < (int) $this->selling_price ? 'tier_qty' : 'retail',
                    ];
                }
            }
        }

        return [
            'unit_price' => (int) $this->selling_price,
            'pricing_mode' => 'retail',
        ];
    }
}

