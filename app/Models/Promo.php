<?php

namespace App\Models;

use App\Support\PosCache;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'name',
        'code',
        'scope',
        'target_type',
        'target_category',
        'discount_type',
        'discount_value',
        'buy_qty',
        'get_qty',
        'gift_allow_multiple',
        'max_discount',
        'min_purchase',
        'branch',
        'exclude_wholesale',
        'exclude_loyalty_points',
        'start_at',
        'end_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'buy_qty' => 'integer',
            'get_qty' => 'integer',
            'gift_allow_multiple' => 'boolean',
            'max_discount' => 'integer',
            'min_purchase' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'exclude_wholesale' => 'boolean',
            'exclude_loyalty_points' => 'boolean',
            'is_active' => 'boolean',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        $flush = static fn () => PosCache::flushProducts();
        static::saved($flush);
        static::deleted($flush);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'promo_products');
    }

    public function isCurrentlyActive(?string $channel = null, ?string $branch = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        if ($this->start_at && $this->start_at->isFuture()) {
            return false;
        }
        if ($this->end_at && $this->end_at->isPast()) {
            return false;
        }
        if ($this->usage_limit !== null && $this->usage_limit > 0 && $this->used_count >= $this->usage_limit) {
            return false;
        }
        if ($channel && $this->scope !== 'both' && $this->scope !== $channel) {
            return false;
        }
        if ($branch && $this->branch && strcasecmp($this->branch, $branch) !== 0) {
            return false;
        }

        return true;
    }

    public function getBadgeLabel(): string
    {
        if ($this->discount_type === 'free_gift') {
            $g = $this->get_qty ?: 1;
            $minText = $this->min_purchase > 0
                ? 'Min. Rp ' . number_format($this->min_purchase, 0, ',', '.')
                : 'Tanpa Min.';
            return "{$minText} → Gratis {$g} Produk";
        }
        if ($this->discount_type === 'buy_x_get_y') {
            $b = $this->buy_qty ?: 2;
            $g = $this->get_qty ?: 1;
            return "Beli {$b} Gratis {$g}";
        }
        if ($this->discount_type === 'percent') {
            return "Diskon {$this->discount_value}%";
        }
        return 'Hemat Rp ' . number_format($this->discount_value, 0, ',', '.');
    }
}
