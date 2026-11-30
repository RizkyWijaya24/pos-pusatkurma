<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberPointLedger extends Model
{
    public const TYPE_EARN = 'earn';
    public const TYPE_REDEEM = 'redeem';
    public const TYPE_EXPIRE = 'expire';
    public const TYPE_VOID_EARN = 'void_earn';
    public const TYPE_VOID_REDEEM = 'void_redeem';
    public const TYPE_REFERRAL_BONUS = 'referral_bonus';
    public const TYPE_ADJUSTMENT = 'adjustment';

    protected $fillable = [
        'member_id',
        'transaction_id',
        'type',
        'points',
        'remaining_points',
        'balance_after',
        'eligible_amount',
        'expires_at',
        'branch',
        'created_by',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'remaining_points' => 'integer',
            'balance_after' => 'integer',
            'eligible_amount' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
