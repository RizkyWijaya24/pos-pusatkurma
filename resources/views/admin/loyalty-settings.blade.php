<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Pengaturan Program Member &amp; Loyalty</h2>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Atur persentase cashback poin, guard anti-bocor margin grosir, kedaluwarsa poin, dan status webhook WhatsApp</p>
            </div>
            <a href="{{ route('admin.members.index') }}"
               class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-emerald-800 text-xs font-extrabold transition shadow-xs">
                Lihat Daftar Member
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm font-bold">
                    {{ session('error') }}
                </div>
            @endif

            @if(!$tableReady)
                <div class="bg-amber-50 border border-amber-200 text-amber-900 p-5 rounded-3xl text-sm font-bold">
                    Tabel `loyalty_settings` belum tersedia. Jalankan `php artisan migrate --force` terlebih dahulu agar pengaturan dapat disimpan permanen ke database.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.loyalty-settings.update') }}" class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6" x-data="{ expiryMode: '{{ old('expiry_mode', $setting->expiry_mode ?? 'rolling_months') }}' }">
                @csrf
                @method('PUT')

                <!-- Status Program & Rate Cashback -->
                <div class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                    <div>
                        <div class="text-sm font-extrabold text-emerald-900">Aktifkan Program Loyalty Retail</div>
                        <p class="text-xs text-emerald-700">Jika dimatikan, kasir tetap dapat memilih member/reseller tanpa menghitung perolehan atau penukaran poin baru.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $setting->is_active) ? 'checked' : '' }} class="rounded border-emerald-400 text-emerald-700 focus:ring-emerald-500 h-5 w-5">
                        <span class="text-xs font-black uppercase text-emerald-900">Aktif</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Cashback Poin (%)</label>
                        <input type="number" step="0.01" min="0" max="20" name="earn_rate_percent" value="{{ old('earn_rate_percent', $setting->earn_rate_percent) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                        <p class="text-[11px] text-slate-400 mt-1">Rekomendasi: 1% - 2% dari item retail eligible.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nilai Tukar 1 Poin (Rp)</label>
                        <input type="number" min="1" max="10000" name="point_value_idr" value="{{ old('point_value_idr', $setting->point_value_idr) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                        <p class="text-[11px] text-slate-400 mt-1">Default: Rp 1 per 1 poin.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Minimal Belanja Dapat Poin (Rp)</label>
                        <input type="number" min="0" name="min_transaction_for_earn" value="{{ old('min_transaction_for_earn', $setting->min_transaction_for_earn) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Minimal Saldo Tukar Poin</label>
                        <input type="number" min="0" name="min_points_to_redeem" value="{{ old('min_points_to_redeem', $setting->min_points_to_redeem) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Maksimal Potongan Poin / Nota (%)</label>
                        <input type="number" step="0.5" min="1" max="100" name="max_redeem_percent" value="{{ old('max_redeem_percent', $setting->max_redeem_percent) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Bonus Referral Belanja Perdana (Poin)</label>
                        <input type="number" min="0" name="referral_bonus_points" value="{{ old('referral_bonus_points', $setting->referral_bonus_points) }}" required class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl">
                    </div>
                </div>

                <!-- Anti-Bocor Margin Guards -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-sm">Aturan Anti-Bocor Margin</h3>
                        <p class="text-xs text-slate-500">Kecualikan item atau kondisi transaksi bermargin tipis dari perhitungan poin belanja.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Satuan Grosir Dikecualikan (pisahkan koma)</label>
                        <input type="text"
                               name="exclude_wholesale_units_raw"
                               value="{{ old('exclude_wholesale_units_raw', implode(', ', $setting->exclude_wholesale_units ?? ['dus', 'karton', 'bal'])) }}"
                               placeholder="dus, karton, bal"
                               class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl bg-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer">
                            <input type="hidden" name="exclude_tiered_price_items" value="0">
                            <input type="checkbox" name="exclude_tiered_price_items" value="1" {{ old('exclude_tiered_price_items', $setting->exclude_tiered_price_items) ? 'checked' : '' }} class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">Kecualikan Item Harga Bertingkat (Qty Grosir)</span>
                        </label>
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer">
                            <input type="hidden" name="exclude_manual_discounted_bill" value="0">
                            <input type="checkbox" name="exclude_manual_discounted_bill" value="1" {{ old('exclude_manual_discounted_bill', $setting->exclude_manual_discounted_bill) ? 'checked' : '' }} class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">Kecualikan Nota Dengan Diskon Manual Kasir</span>
                        </label>
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer">
                            <input type="hidden" name="exclude_affiliated_transactions" value="0">
                            <input type="checkbox" name="exclude_affiliated_transactions" value="1" {{ old('exclude_affiliated_transactions', $setting->exclude_affiliated_transactions) ? 'checked' : '' }} class="mt-0.5 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">Kecualikan Transaksi Komisi Tour Leader B2B</span>
                        </label>
                    </div>
                </div>

                <!-- Expiry Rules -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-sm">Masa Kedaluwarsa Poin (Scheduler Harian)</h3>
                        <p class="text-xs text-slate-500">Poin kedaluwarsa otomatis dicatat lewat perintah `loyalty:expire-points` setiap pukul 01:15.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Mode Kedaluwarsa</label>
                            <select name="expiry_mode" x-model="expiryMode" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl bg-white">
                                <option value="rolling_months">Rolling Bulan dari Transaksi</option>
                                <option value="syawal_date">Tanggal Reset Tetap (Pasca-Syawal)</option>
                                <option value="never">Tidak Pernah Kedaluwarsa</option>
                            </select>
                        </div>
                        <div x-show="expiryMode === 'rolling_months'">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Umur Poin (Bulan)</label>
                            <input type="number" min="1" max="60" name="expiry_months" value="{{ old('expiry_months', $setting->expiry_months) }}" class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl bg-white">
                        </div>
                        <div x-show="expiryMode === 'syawal_date'">
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tanggal Reset Berikutnya</label>
                            <input type="date" name="syawal_expiry_date" value="{{ old('syawal_expiry_date', $setting->syawal_expiry_date?->format('Y-m-d')) }}" class="w-full py-2 px-3 text-sm font-bold border border-slate-200 rounded-xl bg-white">
                        </div>
                    </div>
                </div>

                <!-- Webhook Status Readonly Info -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-extrabold text-slate-800 uppercase">Kesiapan Integrasi Bot WhatsApp (.env)</div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Event `MemberTransactionCompleted` menembak webhook ke: <span class="font-mono text-slate-700">{{ $waWebhookUrl ?: 'Belum dikonfigurasi (WA_BOT_WEBHOOK_URL)' }}</span>
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase {{ $waWebhookEnabled ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                        {{ $waWebhookEnabled ? 'Webhook Aktif' : 'Webhook Nonaktif' }}
                    </span>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-sm font-extrabold shadow-sm transition">
                        Simpan Pengaturan Loyalty
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
