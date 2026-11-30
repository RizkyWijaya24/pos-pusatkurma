<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    public const TIER_RETAIL = 'retail';
    public const TIER_RESELLER = 'reseller';

    protected $fillable = [
        'member_code',
        'name',
        'phone_normalized',
        'tier',
        'referral_code',
        'referred_by_member_id',
        'points_balance',
        'lifetime_points_earned',
        'registered_branch',
        'registered_by',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'points_balance' => 'integer',
            'lifetime_points_earned' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'referred_by_member_id');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Member::class, 'referred_by_member_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function pointLedgers(): HasMany
    {
        return $this->hasMany(MemberPointLedger::class)->orderByDesc('id');
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isReseller(): bool
    {
        return $this->tier === self::TIER_RESELLER;
    }

    public function isRetail(): bool
    {
        return $this->tier === self::TIER_RETAIL;
    }
}
