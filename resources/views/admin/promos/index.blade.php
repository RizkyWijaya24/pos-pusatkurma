<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Promo &amp; Kupon Terintegrasi</h2>
                <p class="text-xs text-slate-400 font-medium">Berlaku otomatis di POS Kasir maupun Katalog /shop</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    <style>
        .pm-wrap { width: 100%; max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
        .pm-grid { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1.35fr); gap: 20px; align-items: start; }
        .pm-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px; box-shadow: 0 2px 10px rgba(15,23,42,.04); }
        .pm-title { font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: #065f46; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 14px; }
        .pm-label { display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 5px; }
        .pm-input { width: 100%; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 8px 11px; font-size: 13px; font-weight: 600; color: #0f172a; box-sizing: border-box; }
        .pm-input:focus { outline: none; border-color: #059669; }
        .pm-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .pm-btn { border: none; border-radius: 12px; padding: 11px 16px; font-size: 12.5px; font-weight: 800; cursor: pointer; }
        .pm-btn-primary { background: #047857; color: #fff; width: 100%; }
        .pm-badge { display: inline-flex; padding: 3px 9px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        @media (max-width: 960px) { .pm-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="pm-wrap" x-data="{
        promoKind: 'auto',
        discountType: 'percent',
        targetType: 'all',
        prodSearch: ''
    }">
        @if(!$tableReady)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold">
                Tabel <code>promos</code> belum dibuat. Jalankan <code>php artisan migrate</code> di server/terminal terlebih dahulu.
            </div>
        @elseif(isset($freeGiftReady) && !$freeGiftReady)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-semibold">
                Upgrade promo <strong>Hadiah Produk Gratis (Min. Belanja)</strong> membutuhkan migrasi terbaru. Jalankan <code>php artisan migrate --force</code> di server/terminal (atau lewat menu Self-Repair) sebelum membuat promo tipe hadiah gratis.
            </div>
        @endif

        @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="pm-grid">
            {{-- Form Buat Promo Baru --}}
            <form method="POST" action="{{ route('admin.promos.store') }}" class="pm-card space-y-3.5">
                @csrf
                <h3 class="pm-title">Buat Promo Baru</h3>

                <div>
                    <label class="pm-label">Nama Promo *</label>
                    <input type="text" name="name" required placeholder="Contoh: Belanja 450rb Gratis Kurma / Buy 2 Get 1" class="pm-input">
                </div>

                <div class="pm-row-2">
                    <div>
                        <label class="pm-label">Mode Promo</label>
                        <select x-model="promoKind" :disabled="discountType === 'free_gift'" class="pm-input">
                            <option value="auto">Otomatis (Tanpa Kode)</option>
                            <option value="coupon">Kode Kupon / Voucher</option>
                        </select>
                    </div>
                    <div>
                        <label class="pm-label">Berlaku Di</label>
                        <select name="scope" class="pm-input">
                            <option value="both">POS Kasir &amp; /shop</option>
                            <option value="pos">POS Kasir Saja</option>
                            <option value="shop">/shop Saja</option>
                        </select>
                    </div>
                </div>

                <div x-show="promoKind === 'coupon' && discountType !== 'free_gift'" style="display:none;">
                    <label class="pm-label">Kode Kupon (Huruf/Angka tanpa spasi)</label>
                    <input type="text" name="code" placeholder="Contoh: BERKAH10" class="pm-input" style="text-transform:uppercase;">
                </div>

                <div class="pm-row-2">
                    <div>
                        <label class="pm-label">Jenis Promo</label>
                        <select name="discount_type"
                                x-model="discountType"
                                @change="if (discountType === 'free_gift') { promoKind = 'auto'; targetType = 'product'; }"
                                class="pm-input">
                            <option value="percent">Diskon Persentase (%)</option>
                            <option value="fixed">Diskon Nominal (Rp)</option>
                            <option value="buy_x_get_y">Beli X Gratis Y (Buy 2 Get 1)</option>
                            <option value="free_gift">Hadiah Produk Gratis (Min. Belanja)</option>
                        </select>
                    </div>
                    <div x-show="discountType === 'percent' || discountType === 'fixed'">
                        <label class="pm-label" x-text="discountType === 'percent' ? 'Nilai Diskon (%)' : 'Potongan (Rp)'"></label>
                        <input type="number" name="discount_value" min="0" value="10" class="pm-input">
                    </div>
                    <div x-show="discountType === 'buy_x_get_y'" style="display:none;" class="pm-row-2">
                        <div>
                            <label class="pm-label">Beli (X)</label>
                            <input type="number" name="buy_qty" min="1" value="2" class="pm-input">
                        </div>
                        <div>
                            <label class="pm-label">Gratis (Y)</label>
                            <input type="number" name="get_qty" min="1" value="1" :disabled="discountType !== 'buy_x_get_y'" class="pm-input">
                        </div>
                    </div>
                    <div x-show="discountType === 'free_gift'" style="display:none;">
                        <label class="pm-label">Jumlah Produk Gratis</label>
                        <input type="number" name="get_qty" min="1" value="1" :disabled="discountType !== 'free_gift'" class="pm-input">
                    </div>
                </div>

                <div x-show="discountType === 'free_gift'" style="display:none;" class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
                    <div class="font-bold">Cara Kerja di Kasir POS &amp; Pesanan Online / Shop:</div>
                    <div>Saat total belanja pelanggan mencapai minimal belanja (misal <strong>Rp 450.000</strong>), kasir POS, halaman Input/Edit Pesanan Online, maupun checkout <code>/shop</code> langsung menampilkan <strong>notifikasi otomatis</strong> untuk menambahkan produk gratis (Rp 0, stok &amp; HPP tetap tercatat rapi).</div>
                    <label class="flex items-center gap-2 cursor-pointer font-bold pt-1">
                        <input type="checkbox" name="gift_allow_multiple" value="1">
                        <span>Berlaku kelipatan (misal belanja 900rb dapat 2x hadiah)</span>
                    </label>
                </div>

                <div class="pm-row-2">
                    <div>
                        <label class="pm-label" x-text="discountType === 'free_gift' ? 'Min. Belanja untuk Dapat Gratis (Rp) *' : 'Min. Belanja (Rp)'"></label>
                        <input type="number" name="min_purchase" min="0" :placeholder="discountType === 'free_gift' ? 'Contoh: 450000' : '0'" value="0" class="pm-input">
                    </div>
                    <div>
                        <label class="pm-label">Cabang (Opsional)</label>
                        <select name="branch" class="pm-input">
                            <option value="">Semua Cabang</option>
                            @foreach($branches as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div x-show="promoKind === 'auto' || discountType === 'free_gift'" class="space-y-2.5">
                    <div class="pm-row-2" x-show="discountType !== 'free_gift'">
                        <div>
                            <label class="pm-label">Target Produk</label>
                            <select name="target_type" x-model="targetType" class="pm-input">
                                <option value="all">Semua Produk</option>
                                <option value="category">Kategori Tertentu</option>
                                <option value="product">Pilih Produk</option>
                            </select>
                        </div>
                        <div x-show="targetType === 'category'" style="display:none;">
                            <label class="pm-label">Pilih Kategori</label>
                            <select name="target_category" class="pm-input">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div x-show="targetType === 'product' || discountType === 'free_gift'" style="display:none;" class="space-y-2">
                        <label class="pm-label" x-text="discountType === 'free_gift' ? 'Pilih Produk Hadiah Gratis * (bisa pilih 1 atau beberapa opsi)' : 'Pilih Produk Target'"></label>
                        <input type="text" x-model="prodSearch" placeholder="Cari produk..." class="pm-input">
                        <div style="max-height:190px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;padding:8px;background:#f8fafc;">
                            @foreach($products as $p)
                                <label class="flex items-center gap-2 py-1 text-xs font-semibold text-slate-700 cursor-pointer"
                                       x-show="prodSearch === '' || '{{ strtolower(addslashes($p->name)) }}'.includes(prodSearch.toLowerCase())">
                                    <input type="checkbox" name="product_ids[]" value="{{ $p->id }}">
                                    <span>{{ $p->name }} <span class="text-slate-400">(Rp {{ number_format($p->selling_price, 0, ',', '.') }} / {{ $p->price_unit }})</span></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="pm-row-2">
                    <div>
                        <label class="pm-label">Mulai (Opsional)</label>
                        <input type="datetime-local" name="start_at" class="pm-input">
                    </div>
                    <div>
                        <label class="pm-label">Berakhir (Opsional)</label>
                        <input type="datetime-local" name="end_at" class="pm-input">
                    </div>
                </div>

                <div class="space-y-1.5 pt-1 text-xs font-semibold text-slate-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="exclude_wholesale" value="1" checked>
                        <span>Jangan gabung dengan harga grosir/reseller (aman margin)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="exclude_loyalty_points" value="1" checked>
                        <span>Item promo tidak mendapat poin loyalty (anti-bocor margin)</span>
                    </label>
                </div>

                <input type="hidden" name="is_active" value="1">
                <button type="submit" @if(!$tableReady) disabled @endif class="pm-btn pm-btn-primary">
                    Simpan Promo
                </button>
            </form>

            {{-- Daftar Promo Aktif --}}
            <div class="pm-card">
                <h3 class="pm-title">Daftar Promo ({{ $promos->count() }})</h3>
                <div class="space-y-3">
                    @forelse($promos as $pr)
                        <div class="p-3.5 rounded-2xl border {{ $pr->is_active ? 'border-emerald-200 bg-emerald-50/30' : 'border-slate-200 bg-slate-50 opacity-70' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <strong class="text-sm text-slate-900">{{ $pr->name }}</strong>
                                        @if(!$pr->is_active)
                                            <span class="pm-badge" style="background:#e2e8f0;color:#475569;">Nonaktif</span>
                                        @elseif($pr->start_at && $pr->start_at->isFuture())
                                            <span class="pm-badge" style="background:#fef3c7;color:#92400e;">Terjadwal (Mulai {{ $pr->start_at->format('d M Y H:i') }})</span>
                                        @elseif($pr->end_at && $pr->end_at->isPast())
                                            <span class="pm-badge" style="background:#fee2e2;color:#991b1b;">Berakhir</span>
                                        @else
                                            <span class="pm-badge" style="background:#bbf7d0;color:#14532d;">Aktif Sekarang</span>
                                        @endif
                                        <span class="pm-badge" style="{{ $pr->discount_type === 'free_gift' ? 'background:#fef3c7;color:#92400e;' : 'background:#d1fae5;color:#065f46;' }}">{{ $pr->getBadgeLabel() }}</span>
                                        @if($pr->discount_type === 'free_gift')
                                            <span class="pm-badge" style="background:#dcfce7;color:#166534;">
                                                {{ $pr->scope === 'both' ? 'Hadiah Gratis POS & Shop' : ($pr->scope === 'shop' ? 'Hadiah Gratis Shop' : 'Hadiah Gratis POS') }}
                                            </span>
                                            @if($pr->gift_allow_multiple)
                                                <span class="pm-badge" style="background:#ede9fe;color:#5b21b6;">Kelipatan</span>
                                            @endif
                                        @elseif($pr->code)
                                            <span class="pm-badge" style="background:#fef3c7;color:#92400e;">Kode: {{ $pr->code }}</span>
                                        @else
                                            <span class="pm-badge" style="background:#e0f2fe;color:#075985;">Otomatis</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        Channel: <strong>{{ strtoupper($pr->scope) }}</strong>
                                        @if($pr->discount_type === 'free_gift')
                                            &middot; Hadiah: <strong>{{ $pr->products->pluck('name')->take(3)->join(', ') }}{{ $pr->products->count() > 3 ? ' (+' . ($pr->products->count() - 3) . ' lainnya)' : '' }}</strong>
                                            &middot; Diklaim: <strong>{{ $pr->used_count }}x</strong>
                                        @else
                                            &middot; Target: <strong>{{ $pr->target_type === 'product' ? ($pr->products->count() . ' produk') : ($pr->target_category ?: 'Semua') }}</strong>
                                        @endif
                                        @if($pr->branch) &middot; Cabang: <strong>{{ $pr->branch }}</strong> @endif
                                        @if($pr->code) &middot; Dipakai: <strong>{{ $pr->used_count }}x</strong> @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form method="POST" action="{{ route('admin.promos.toggle', $pr) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold border border-slate-200 bg-white">
                                            {{ $pr->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.promos.destroy', $pr) }}" onsubmit="return confirm('Hapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-8 text-center">Belum ada promo dibuat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
