<?php

namespace App\Http\Controllers;

use App\Models\LoyaltySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LoyaltySettingController extends Controller
{
    public function edit(): View
    {
        $tableReady = Schema::hasTable('loyalty_settings');
        $setting = LoyaltySetting::current();

        return view('admin.loyalty-settings', [
            'tableReady' => $tableReady,
            'setting' => $setting,
            'waWebhookEnabled' => (bool) config('services.wa_bot.enabled'),
            'waWebhookUrl' => (string) (config('services.wa_bot.webhook_url') ?? ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (!Schema::hasTable('loyalty_settings')) {
            return back()->with('error', 'Tabel pengaturan loyalty belum tersedia. Jalankan migrasi terlebih dahulu.');
        }

        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'earn_rate_percent' => ['required', 'numeric', 'min:0', 'max:20'],
            'point_value_idr' => ['required', 'integer', 'min:1', 'max:10000'],
            'min_transaction_for_earn' => ['required', 'integer', 'min:0'],
            'min_points_to_redeem' => ['required', 'integer', 'min:0'],
            'max_redeem_percent' => ['required', 'numeric', 'min:1', 'max:100'],
            'exclude_wholesale_units_raw' => ['nullable', 'string', 'max:255'],
            'exclude_tiered_price_items' => ['nullable', 'boolean'],
            'exclude_manual_discounted_bill' => ['nullable', 'boolean'],
            'exclude_affiliated_transactions' => ['nullable', 'boolean'],
            'expiry_mode' => ['required', 'in:rolling_months,syawal_date,never'],
            'expiry_months' => ['required', 'integer', 'min:1', 'max:60'],
            'syawal_expiry_date' => ['nullable', 'date'],
            'referral_bonus_points' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);

        $rawUnits = (string) ($validated['exclude_wholesale_units_raw'] ?? '');
        $excludedUnits = collect(explode(',', $rawUnits))
            ->map(fn ($u) => strtolower(trim($u)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $setting = LoyaltySetting::first() ?? new LoyaltySetting();
        $setting->fill([
            'is_active' => $request->boolean('is_active'),
            'earn_rate_percent' => round((float) $validated['earn_rate_percent'], 2),
            'point_value_idr' => (int) $validated['point_value_idr'],
            'min_transaction_for_earn' => (int) $validated['min_transaction_for_earn'],
            'min_points_to_redeem' => (int) $validated['min_points_to_redeem'],
            'max_redeem_percent' => round((float) $validated['max_redeem_percent'], 2),
            'exclude_wholesale_units' => $excludedUnits,
            'exclude_tiered_price_items' => $request->boolean('exclude_tiered_price_items'),
            'exclude_manual_discounted_bill' => $request->boolean('exclude_manual_discounted_bill'),
            'exclude_affiliated_transactions' => $request->boolean('exclude_affiliated_transactions'),
            'expiry_mode' => $validated['expiry_mode'],
            'expiry_months' => (int) $validated['expiry_months'],
            'syawal_expiry_date' => $validated['expiry_mode'] === 'syawal_date' ? ($validated['syawal_expiry_date'] ?? null) : null,
            'referral_bonus_points' => (int) $validated['referral_bonus_points'],
        ]);
        $setting->save();

        LoyaltySetting::flushCache();

        return back()->with('success', 'Pengaturan program Member & Loyalty berhasil disimpan.');
    }
}
