<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class BudgetPackageTemplate extends Model
{
    protected $table = 'budget_package_templates';

    protected $fillable = [
        'title',
        'target_budget',
        'occasion',
        'package_count',
        'price_mode',
        'items',
        'notes',
        'show_in_shop',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_budget' => 'integer',
            'package_count' => 'integer',
            'items'         => 'array',
            'show_in_shop'  => 'boolean',
        ];
    }

    private static ?bool $tableExistsCache = null;

    public static function tableReady(): bool
    {
        if (self::$tableExistsCache === null) {
            try {
                self::$tableExistsCache = Schema::hasTable('budget_package_templates');
            } catch (\Throwable) {
                self::$tableExistsCache = false;
            }
        }
        return self::$tableExistsCache;
    }

    public static function resetTableReadyCache(): void
    {
        self::$tableExistsCache = null;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
