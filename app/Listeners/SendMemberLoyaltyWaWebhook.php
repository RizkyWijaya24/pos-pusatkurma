<?php

namespace App\Listeners;

use App\Events\MemberTransactionCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class SendMemberLoyaltyWaWebhook implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;

    public int $backoff = 30;

    public function handle(MemberTransactionCompleted $event): void
    {
        if (!config('services.wa_bot.enabled')) {
            return;
        }

        $webhookUrl = trim((string) config('services.wa_bot.webhook_url'));
        if ($webhookUrl === '') {
            return;
        }

        $trx = $event->transaction->fresh(['member']);
        $member = $event->member?->fresh() ?? $trx?->member;
        if (!$trx || !$member || empty($member->phone_normalized)) {
            return;
        }

        $payload = [
            'event' => 'member_transaction_' . $event->trigger,
            'timestamp' => now()->toIso8601String(),
            'member' => [
                'id' => $member->id,
                'member_code' => $member->member_code,
                'name' => $member->name,
                'phone' => $member->phone_normalized,
                'tier' => $member->tier,
                'points_balance' => (int) $member->points_balance,
            ],
            'transaction' => [
                'id' => $trx->id,
                'code' => $trx->transaction_code,
                'branch' => $trx->branch,
                'total_price' => (int) $trx->total_price,
                'points_redeemed' => (int) ($trx->points_redeemed ?? 0),
                'points_discount' => (int) ($trx->points_discount ?? 0),
                'points_earned' => (int) ($trx->points_earned ?? 0),
                'payment_method' => $trx->payment_method,
                'payment_status' => $trx->payment_status,
                'digital_receipt_url' => URL::signedRoute('receipt.digital', ['transaction' => $trx->id]),
            ],
        ];

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $secret = (string) config('services.wa_bot.webhook_secret', '');
        $headers = ['Content-Type' => 'application/json', 'Accept' => 'application/json'];
        if ($secret !== '') {
            $headers['X-Webhook-Signature'] = hash_hmac('sha256', (string) $json, $secret);
        }

        $response = Http::timeout((int) config('services.wa_bot.timeout', 5))
            ->withHeaders($headers)
            ->withBody((string) $json, 'application/json')
            ->post($webhookUrl);

        if ($response->failed()) {
            Log::warning('WA Bot webhook delivery failed', [
                'status' => $response->status(),
                'transaction_id' => $trx->id,
            ]);
            $response->throw();
        }
    }
}
