<?php

namespace App\Events;

use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MemberTransactionCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Transaction $transaction,
        public ?Member $member = null,
        public string $trigger = 'checkout', // checkout | dp_settled
    ) {}
}
