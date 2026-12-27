<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-emerald-50 dark:bg-dp-800 rounded-xl">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Log Aktivitas Produk</h2>
                    <p class="text-xs text-slate-400 font-medium">Riwayat produk baru, ganti nama/SKU, update harga modal/jual/grosir, ubah status, &amp; hapus</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                @if($tableReady)
                    <form method="POST" action="{{ route('owner.product-logs.backfill') }}"
                          class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 px-2.5 py-1.5 rounded-xl"
                          onsubmit="return confirm('Tarik produk baru yang belum punya log pendaftaran sejak tanggal dipilih? Aman & anti-duplikat.')">
                        @csrf
                        <label for="backfill_since_date" class="text-[11px] font-bold text-amber-900 whitespace-nowrap">Tarik sejak:</label>
                        <input type="date" id="backfill_since_date" name="since_date"
                               value="{{ request('start_date', now()->subDays(2)->format('Y-m-d')) }}"
                               class="text-[11px] font-bold border border-amber-300 rounded-lg px-2 py-1 bg-white text-slate-800">
                        <button type="submit"
                                class="inline-flex items-center gap-1 text-xs font-extrabold bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-lg transition-colors shadow-sm whitespace-nowrap">
                            Tarik ke Log
                        </button>
                    </form>
                    @if(!empty($shareProducts))
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('open-share-wa-logs'))"
                                class="inline-flex items-center gap-1.5 text-xs font-extrabold bg-emerald-700 hover:bg-emerald-800 text-white px-3.5 py-2 rounded-xl transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>Share WA Produk Baru ({{ count($shareProducts) }})</span>
                        </button>
                    @endif
                    <a href="{{ route('owner.product-logs.export', request()->query()) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-xl transition-colors shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        Export Excel
                    </a>
                @endif
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600 px-3 py-2 rounded-xl bg-slate-100 hover:bg-emerald-50 transition-colors">
                    &larr; Inventori Produk
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex flex-col gap-6">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-4 py-3 text-xs font-bold text-emerald-900">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 rounded-2xl px-4 py-3 text-xs font-bold text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if(!$tableReady)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-900">
                <div class="font-extrabold mb-1">Tabel Log Aktivitas Produk Belum Dimigrasi</div>
                <p class="text-xs leading-relaxed">
                    Jalankan perintah <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-amber-200">php artisan migrate</code> di server/lokal untuk mengaktifkan tabel <code class="font-mono">product_activity_logs</code>. Setelah migrasi, setiap pendaftaran barang baru, ganti nama, dan update harga otomatis tercatat di halaman ini.
                </p>
            </div>
        @else
            {{-- 4 Kartu Ringkasan --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 shadow-sm">
                    <div class="text-[10px] font-black text-emerald-700 uppercase tracking-wider">Produk Baru Terdaftar</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['created']) }}</div>
                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">Sesuai filter aktif</div>
                </div>
                <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 shadow-sm">
                    <div class="text-[10px] font-black text-amber-700 uppercase tracking-wider">Perubahan Harga</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['price_updated']) }}</div>
                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">HPP, jual, reseller, &amp; tier</div>
                </div>
                <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 shadow-sm">
                    <div class="text-[10px] font-black text-indigo-700 uppercase tracking-wider">Ganti Nama / SKU</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['renamed']) }}</div>
                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">Bisa dicari lewat nama lama</div>
                </div>
                <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 shadow-sm">
                    <div class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Total Aktivitas</div>
                    <div class="text-2xl font-black text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['total']) }}</div>
                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">Mutasi stok tetap di Log Stok</div>
                </div>
            </div>

            {{-- Active Product Pill if filtered from Inventory row --}}
            @if($selectedProduct)
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-4 py-3 flex items-center justify-between gap-3 flex-wrap">
                    <div class="text-xs font-bold text-emerald-900">
                        Menampilkan riwayat khusus produk: <span class="font-black">{{ $selectedProduct->name }}</span>
                        @if($selectedProduct->sku)
                            <span class="font-mono text-emerald-700 ml-1">({{ $selectedProduct->sku }})</span>
                        @endif
                    </div>
                    <a href="{{ route('owner.product-logs') }}" class="text-xs font-extrabold text-emerald-800 hover:underline">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @endif

            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('owner.product-logs') }}" class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 shadow-sm">
                @if(request('product_id'))
                    <input type="hidden" name="product_id" value="{{ request('product_id') }}">
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    <div class="lg:col-span-2">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-1">Cari Nama Baru / Nama Lama / SKU / PO</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Ketik nama lama, nama baru, SKU, atau kode PO..."
                               class="w-full text-xs font-semibold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-1">Jenis Aktivitas</label>
                        <select name="action_type" class="w-full text-xs font-bold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 bg-slate-50 dark:bg-dp-800 dark:text-white">
                            <option value="all" {{ request('action_type', 'all') === 'all' ? 'selected' : '' }}>Semua Aktivitas</option>
                            <option value="created" {{ request('action_type') === 'created' ? 'selected' : '' }}>Produk Baru</option>
                            <option value="renamed" {{ request('action_type') === 'renamed' ? 'selected' : '' }}>Ganti Nama / SKU</option>
                            <option value="price_updated" {{ request('action_type') === 'price_updated' ? 'selected' : '' }}>Update Harga</option>
                            <option value="status_changed" {{ request('action_type') === 'status_changed' ? 'selected' : '' }}>Ubah Status</option>
                            <option value="photo_updated" {{ request('action_type') === 'photo_updated' ? 'selected' : '' }}>Update Foto</option>
                            <option value="updated" {{ request('action_type') === 'updated' ? 'selected' : '' }}>Edit Info Lain</option>
                            <option value="deleted" {{ request('action_type') === 'deleted' ? 'selected' : '' }}>Produk Dihapus</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-1">Sumber</label>
                        <select name="source" class="w-full text-xs font-bold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 bg-slate-50 dark:bg-dp-800 dark:text-white">
                            <option value="all" {{ request('source', 'all') === 'all' ? 'selected' : '' }}>Semua Sumber</option>
                            <option value="admin_product" {{ request('source') === 'admin_product' ? 'selected' : '' }}>Edit Produk Admin</option>
                            <option value="purchase_hpp" {{ request('source') === 'purchase_hpp' ? 'selected' : '' }}>Update HPP Pembelian</option>
                            <option value="purchase_quick_create" {{ request('source') === 'purchase_quick_create' ? 'selected' : '' }}>Daftar Cepat Pembelian</option>
                            <option value="fast_upload" {{ request('source') === 'fast_upload' ? 'selected' : '' }}>Fast Upload Foto</option>
                            <option value="category_rename" {{ request('source') === 'category_rename' ? 'selected' : '' }}>Rename Kategori</option>
                            <option value="shop_settings" {{ request('source') === 'shop_settings' ? 'selected' : '' }}>Pengaturan Shop</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-1">Pelaku</label>
                        <select name="changed_by" class="w-full text-xs font-bold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 bg-slate-50 dark:bg-dp-800 dark:text-white">
                            <option value="">Semua User</option>
                            @foreach($actors as $actor)
                                <option value="{{ $actor->id }}" {{ (string) request('changed_by') === (string) $actor->id ? 'selected' : '' }}>
                                    {{ $actor->name }} ({{ ucfirst($actor->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
                            Filter
                        </button>
                        <a href="{{ route('owner.product-logs') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 py-2.5 rounded-xl transition-colors text-center">
                            Reset
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 mt-3 pt-3 border-t border-slate-100 dark:border-dp-700">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full text-xs font-semibold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2 bg-slate-50 dark:bg-dp-800 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full text-xs font-semibold border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2 bg-slate-50 dark:bg-dp-800 dark:text-white">
                    </div>
                </div>
            </form>

            {{-- Tabel Log Kronologis --}}
            <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="bg-slate-50 dark:bg-dp-800 border-b border-slate-200 dark:border-dp-700">
                            <tr class="text-[10px] font-black text-slate-500 uppercase tracking-wider">
                                <th class="px-4 py-3 whitespace-nowrap">Waktu</th>
                                <th class="px-4 py-3">Produk &amp; SKU</th>
                                <th class="px-3 py-3 text-center whitespace-nowrap">Jenis Aksi</th>
                                <th class="px-4 py-3">Rincian Perubahan (Lama &rarr; Baru)</th>
                                <th class="px-4 py-3 whitespace-nowrap">Sumber &amp; Pelaku</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-dp-700">
                            @forelse($logs as $log)
                                @php
                                    $meta = $log->action_meta;
                                    $changes = is_array($log->changes) ? $log->changes : [];
                                @endphp
                                <tr class="hover:bg-slate-50/70 dark:hover:bg-dp-800/70 transition-colors">
                                    <td class="px-4 py-3.5 whitespace-nowrap align-top">
                                        <div class="font-bold text-slate-800 dark:text-slate-100">
                                            {{ $log->created_at ? $log->created_at->format('d M Y') : '-' }}
                                        </div>
                                        <div class="text-[11px] font-mono text-slate-400">
                                            {{ $log->created_at ? $log->created_at->format('H:i:s') : '' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5 align-top">
                                        <div class="font-extrabold text-slate-800 dark:text-slate-100">
                                            @if($log->product_id)
                                                <a href="{{ route('owner.product-logs', ['product_id' => $log->product_id]) }}"
                                                   class="hover:text-emerald-700 transition-colors"
                                                   title="Filter riwayat produk ini">
                                                    {{ $log->product_name }}
                                                </a>
                                            @else
                                                <span>{{ $log->product_name }}</span>
                                                <span class="text-[9px] font-bold text-rose-600 ml-1">(Terhapus)</span>
                                            @endif
                                        </div>
                                        @if($log->product_sku)
                                            <div class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $log->product_sku }}</div>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3.5 text-center align-top whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $meta['bg'] }}">
                                            {{ $meta['label'] }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3.5 align-top">
                                        @if(!empty($changes) && !in_array($log->action_type, ['created', 'deleted'], true))
                                            <div class="flex flex-col gap-1.5">
                                                @foreach($changes as $field => $diff)
                                                    @php
                                                        $label = $diff['label'] ?? $field;
                                                        $old   = $diff['old'] ?? null;
                                                        $new   = $diff['new'] ?? null;
                                                    @endphp
                                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] leading-snug">
                                                        <span class="font-bold text-slate-500">{{ $label }}:</span>
                                                        @if(in_array($field, ['cost_price', 'selling_price', 'reseller_price'], true))
                                                            @php
                                                                $oldStr = $old === null ? '-' : 'Rp ' . number_format((int) $old, 0, ',', '.');
                                                                $newStr = $new === null ? '-' : 'Rp ' . number_format((int) $new, 0, ',', '.');
                                                                $diffRp = ($old !== null && $new !== null) ? ((int) $new - (int) $old) : null;
                                                                $pctStr = ($diffRp !== null && (int) $old > 0) ? number_format(abs($diffRp / (int) $old) * 100, 1) . '%' : null;
                                                            @endphp
                                                            <span class="line-through text-slate-400 font-semibold">{{ $oldStr }}</span>
                                                            <span class="text-slate-400">&rarr;</span>
                                                            <span class="font-black text-slate-800 dark:text-slate-100">{{ $newStr }}</span>
                                                            @if($diffRp !== null && $diffRp !== 0)
                                                                <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded {{ $diffRp > 0 ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-800' }}">
                                                                    {{ $diffRp > 0 ? '+' : '-' }}Rp {{ number_format(abs($diffRp), 0, ',', '.') }}{{ $pctStr ? ' (' . ($diffRp > 0 ? '+' : '-') . $pctStr . ')' : '' }}
                                                                </span>
                                                            @endif
                                                        @elseif(in_array($field, ['is_active', 'is_active_in_shop', 'is_bundle', 'is_point_eligible'], true))
                                                            <span class="text-slate-400 font-semibold">{{ $old ? 'Aktif' : 'Nonaktif' }}</span>
                                                            <span class="text-slate-400">&rarr;</span>
                                                            <span class="font-extrabold {{ $new ? 'text-emerald-700' : 'text-rose-700' }}">{{ $new ? 'Aktif' : 'Nonaktif' }}</span>
                                                        @elseif($field === 'price_tiers')
                                                            <span class="text-slate-500">{{ is_array($old) ? count($old) : 0 }} tier</span>
                                                            <span class="text-slate-400">&rarr;</span>
                                                            <span class="font-extrabold text-amber-800">{{ is_array($new) ? count($new) : 0 }} tier grosir</span>
                                                        @elseif($field === 'image_path')
                                                            <span class="font-semibold text-teal-700">{{ empty($old) ? 'Foto produk ditambahkan' : 'Foto produk diganti' }}</span>
                                                        @else
                                                            <span class="line-through text-slate-400 font-semibold">{{ ($old === null || $old === '') ? '-' : $old }}</span>
                                                            <span class="text-slate-400">&rarr;</span>
                                                            <span class="font-extrabold text-indigo-800 dark:text-indigo-300">{{ ($new === null || $new === '') ? '-' : $new }}</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-slate-700 dark:text-slate-200 font-semibold leading-relaxed">{{ $log->summary }}</div>
                                        @endif

                                        @if($log->notes)
                                            <div class="text-[11px] text-slate-500 mt-1.5 bg-slate-50 dark:bg-dp-800 px-2.5 py-1 rounded-lg border border-slate-100 dark:border-dp-700 inline-block">
                                                {{ $log->notes }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                        <div class="font-bold text-slate-700 dark:text-slate-200">{{ $log->changed_by_name ?: 'Sistem' }}</div>
                                        <div class="text-[10px] font-semibold text-slate-400 mt-0.5">{{ $log->source_label }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-4 text-center text-slate-400">
                                        <div class="font-bold text-slate-600 dark:text-slate-300">Belum ada aktivitas produk yang tercatat.</div>
                                        <p class="text-xs mt-1">Setiap pendaftaran produk baru, ganti nama, update harga, atau hapus produk akan otomatis muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($logs, 'hasPages') && $logs->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-100 dark:border-dp-700">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if($tableReady && !empty($shareProducts))
        <script type="application/json" id="log-share-products-data">@json($shareProducts)</script>
        <div x-data="{
                show: false,
                items: JSON.parse(document.getElementById('log-share-products-data').textContent || '[]'),
                selectedIds: [],
                audience: 'customer',
                includeReseller: false,
                includeShopLink: true,
                text: '',
                copied: false,
                shopName: @js($shopName ?? 'Pusat Kurma Cianjur'),
                shopUrl: @js($shopUrl ?? url('/shop')),
                init() {
                    window.addEventListener('open-share-wa-logs', () => {
                        this.selectedIds = this.items.map(p => p.id);
                        this.rebuild();
                        this.show = true;
                    });
                },
                formatRp(n) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(n) || 0));
                },
                priceLabel(p) {
                    const u = String(p.price_unit || 'pcs').toLowerCase();
                    const s = parseInt(p.selling_price, 10) || 0;
                    if (u === 'gram') {
                        let p500 = s * 500, p1000 = s * 1000;
                        if (Array.isArray(p.price_tiers)) {
                            for (const t of p.price_tiers) {
                                const min = parseFloat(t.min_qty) || 0;
                                const max = t.max_qty !== '' && t.max_qty !== null && t.max_qty !== undefined ? parseFloat(t.max_qty) : Infinity;
                                if (500 >= min && 500 <= max) p500 = (parseInt(t.price, 10) || s) * 500;
                                if (1000 >= min && 1000 <= max) p1000 = (parseInt(t.price, 10) || s) * 1000;
                            }
                        }
                        return `${this.formatRp(p500)} / 500g (${this.formatRp(p1000)} / kg)`;
                    }
                    return `${this.formatRp(s)} / ${u}`;
                },
                toggle(id) {
                    this.selectedIds = this.selectedIds.includes(id)
                        ? this.selectedIds.filter(i => i !== id)
                        : [...this.selectedIds, id];
                    this.rebuild();
                },
                selectAll(flag) {
                    this.selectedIds = flag ? this.items.map(p => p.id) : [];
                    this.rebuild();
                },
                rebuild() {
                    const picked = this.items.filter(p => this.selectedIds.includes(p.id));
                    if (picked.length === 0) {
                        this.text = 'Pilih minimal 1 produk untuk dibagikan ke WhatsApp.';
                        return;
                    }
                    const todayStr = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                    const lines = [];
                    if (this.audience === 'formal_store') {
                        lines.push('*PEMBERITAHUAN RESMI — PRODUK BARU & KETETAPAN HARGA*');
                        lines.push(`*${this.shopName.toUpperCase()}*`);
                        lines.push(`Tanggal: ${todayStr}`);
                        lines.push('');
                        lines.push('Yth. Seluruh Tim & Kasir Cabang,');
                        lines.push('Dengan ini kami sampaikan daftar produk baru yang telah resmi terdaftar pada sistem POS beserta ketetapan harga jualnya:');
                        lines.push('');
                        picked.forEach((p, idx) => {
                            lines.push(`${idx + 1}. *${p.name}*`);
                            lines.push(`   • SKU: ${p.sku || '-'}`);
                            lines.push(`   • Kategori: ${p.category || '-'}`);
                            lines.push(`   • Harga Jual: *${this.priceLabel(p)}*`);
                            if (this.includeReseller && p.reseller_price) {
                                lines.push(`   • Harga Reseller: ${this.formatRp(p.reseller_price)} / ${p.price_unit}`);
                            }
                            lines.push(`   • Stok Tersedia: ${p.stock} ${p.price_unit}`);
                        });
                        lines.push('');
                        lines.push('Mohon agar seluruh kasir dan staf toko menjadikan daftar harga di atas sebagai acuan transaksi. Apabila terdapat kendala stok atau perbedaan data, harap segera berkoordinasi dengan Admin.');
                        lines.push('');
                        lines.push('Demikian pemberitahuan ini disampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.');
                        lines.push('');
                        lines.push('Hormat kami,');
                        lines.push(`*Manajemen ${this.shopName}*`);
                    } else if (this.audience === 'internal') {
                        lines.push(`*INFO PRODUK BARU & HARGA — ${this.shopName.toUpperCase()}*`);
                        lines.push('Update daftar produk baru & harga aktif di Kasir:');
                        lines.push('');
                        picked.forEach((p, idx) => {
                            lines.push(`${idx + 1}. *${p.name}* (${p.sku || '-'})`);
                            lines.push(`   • Kategori: ${p.category || '-'}`);
                            lines.push(`   • Harga Jual: *${this.priceLabel(p)}*`);
                            if (this.includeReseller && p.reseller_price) {
                                lines.push(`   • Harga Reseller: ${this.formatRp(p.reseller_price)} / ${p.price_unit}`);
                            }
                            lines.push(`   • Stok: ${p.stock} ${p.price_unit}`);
                        });
                    } else {
                        lines.push(`Assalamu'alaikum Kak 😊`);
                        lines.push(`*READY PRODUK BARU DI ${this.shopName.toUpperCase()}* ✨`);
                        lines.push('');
                        picked.forEach((p, idx) => {
                            lines.push(`${idx + 1}. *${p.name}*`);
                            lines.push(`   Harga: *${this.priceLabel(p)}*`);
                            if (this.includeReseller && p.reseller_price) {
                                lines.push(`   Khusus Reseller: ${this.formatRp(p.reseller_price)} / ${p.price_unit}`);
                            }
                        });
                        lines.push('');
                        lines.push('Stok ready & fresh! Minat langsung balas chat ini ya Kak 🙏');
                        if (this.includeShopLink && this.shopUrl) {
                            lines.push(`Lihat katalog lengkap: ${this.shopUrl}`);
                        }
                    }
                    this.text = lines.join('\n');
                },
                async copyText() {
                    try {
                        await navigator.clipboard.writeText(this.text);
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2200);
                    } catch (e) {}
                }
             }"
             x-show="show"
             style="display:none;"
             @keydown.escape.window="show = false"
             class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-dp-900 rounded-3xl p-6 w-full max-w-2xl border border-slate-200 dark:border-dp-700 shadow-2xl flex flex-col gap-4 max-h-[90vh] overflow-y-auto" @click.away="show = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-base">Share WA Produk Baru &amp; Harganya</h3>
                        <p class="text-xs text-slate-500">Otomatis menarik produk baru/update harga dari daftar log aktif.</p>
                    </div>
                    <button type="button" @click="show = false" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl">✕</button>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 p-3 rounded-2xl border border-slate-200">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" @click="audience = 'customer'; rebuild()" :class="audience === 'customer' ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1.5 rounded-xl text-xs font-extrabold">Broadcast Customer</button>
                        <button type="button" @click="audience = 'formal_store'; rebuild()" :class="audience === 'formal_store' ? 'bg-amber-700 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1.5 rounded-xl text-xs font-extrabold">Formal Grup Toko</button>
                        <button type="button" @click="audience = 'internal'; rebuild()" :class="audience === 'internal' ? 'bg-slate-800 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1.5 rounded-xl text-xs font-extrabold">Ringkas Kasir</button>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                        <label class="inline-flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" x-model="includeReseller" @change="rebuild()" class="rounded border-slate-300 text-emerald-600 h-4 w-4">
                            <span>Harga Reseller</span>
                        </label>
                        <label x-show="audience === 'customer'" class="inline-flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" x-model="includeShopLink" @change="rebuild()" class="rounded border-slate-300 text-emerald-600 h-4 w-4">
                            <span>Link /shop</span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-700">Pilih Produk (<span x-text="selectedIds.length"></span> / <span x-text="items.length"></span>)</span>
                        <div class="flex gap-1.5">
                            <button type="button" @click="selectAll(true)" class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[11px] font-extrabold">Centang Semua</button>
                            <button type="button" @click="selectAll(false)" class="px-2.5 py-1 bg-slate-100 text-slate-600 border border-slate-200 rounded-lg text-[11px] font-extrabold">Uncentang Semua</button>
                        </div>
                    </div>
                    <div class="max-h-40 overflow-y-auto border border-slate-200 rounded-2xl divide-y divide-slate-100">
                        <template x-for="p in items" :key="p.id">
                            <label class="flex items-center justify-between gap-3 p-2.5 hover:bg-emerald-50/50 cursor-pointer">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox" :checked="selectedIds.includes(p.id)" @change="toggle(p.id)" class="rounded border-slate-300 text-emerald-600 h-4 w-4 shrink-0">
                                    <span class="text-xs font-extrabold text-slate-800 truncate" x-text="p.name"></span>
                                </div>
                                <span class="text-xs font-black text-emerald-700 shrink-0" x-text="priceLabel(p)"></span>
                            </label>
                        </template>
                    </div>
                </div>

                <textarea x-model="text" rows="8" class="w-full text-xs border-slate-200 rounded-2xl p-3 bg-emerald-50/40 focus:bg-white focus:border-emerald-500 leading-relaxed"></textarea>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="show = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">Tutup</button>
                    <button type="button" @click="copyText()" :disabled="selectedIds.length === 0" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-extrabold text-xs rounded-xl">
                        <span x-text="copied ? 'Tersalin!' : 'Salin Teks'"></span>
                    </button>
                    <a :href="selectedIds.length > 0 ? ('https://wa.me/?text=' + encodeURIComponent(text)) : '#'"
                       :target="selectedIds.length > 0 ? '_blank' : '_self'"
                       rel="noopener noreferrer"
                       @click="if(selectedIds.length === 0) $event.preventDefault()"
                       :class="selectedIds.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-slate-300 text-slate-500 cursor-not-allowed'"
                       class="px-5 py-2 font-extrabold text-xs rounded-xl shadow-md">
                        Buka &amp; Share ke WhatsApp
                    </a>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
