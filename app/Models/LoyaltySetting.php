<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class LoyaltySetting extends Model
{
    public const CACHE_KEY = 'loyalty_settings_current';

    protected $fillable = [
        'is_active',
        'earn_rate_percent',
        'point_value_idr',
        'min_transaction_for_earn',
        'min_points_to_redeem',
        'max_redeem_percent',
        'exclude_wholesale_units',
        'exclude_tiered_price_items',
        'exclude_manual_discounted_bill',
        'exclude_affiliated_transactions',
        'expiry_mode',
        'expiry_months',
        'syawal_expiry_date',
        'referral_bonus_points',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'earn_rate_percent' => 'float',
            'point_value_idr' => 'integer',
            'min_transaction_for_earn' => 'integer',
            'min_points_to_redeem' => 'integer',
            'max_redeem_percent' => 'float',
            'exclude_wholesale_units' => 'array',
            'exclude_tiered_price_items' => 'boolean',
            'exclude_manual_discounted_bill' => 'boolean',
            'exclude_affiliated_transactions' => 'boolean',
            'expiry_months' => 'integer',
            'syawal_expiry_date' => 'date',
            'referral_bonus_points' => 'integer',
        ];
    }

    public static function defaultAttributes(): array
    {
        return [
            'is_active' => true,
            'earn_rate_percent' => 1.50,
            'point_value_idr' => 1,
            'min_transaction_for_earn' => 50000,
            'min_points_to_redeem' => 5000,
            'max_redeem_percent' => 50.00,
            'exclude_wholesale_units' => ['dus', 'karton', 'bal'],
            'exclude_tiered_price_items' => true,
            'exclude_manual_discounted_bill' => true,
            'exclude_affiliated_transactions' => true,
            'expiry_mode' => 'rolling_months',
            'expiry_months' => 12,
            'syawal_expiry_date' => null,
            'referral_bonus_points' => 0,
        ];
    }

    /**
     * Fetch active loyalty configuration safely (with in-memory default if DB/table is unavailable).
     */
    public static function current(): self
    {
        try {
            if (!Schema::hasTable('loyalty_settings')) {
                return new self(self::defaultAttributes());
            }

            return Cache::remember(self::CACHE_KEY, 600, function () {
                $existing = self::first();
                if ($existing) {
                    return $existing;
                }
                return self::create(self::defaultAttributes());
            });
        } catch (\Throwable) {
            return new self(self::defaultAttributes());
        }
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
