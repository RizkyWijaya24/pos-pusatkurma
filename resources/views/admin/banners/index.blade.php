<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-emerald-50 dark:bg-dp-800 rounded-xl">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Banner Promo Shop</h2>
                    <p class="text-xs text-slate-400 font-medium">Kelola banner editorial &amp; poster Canva di halaman katalog publik (/shop)</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('shop.index') }}" target="_blank" rel="noopener" class="text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">
                    Lihat di Shop
                </a>
                <a href="{{ route('admin.dashboard', ['tab' => 'settings']) }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600 flex items-center gap-1 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Pengaturan Shop
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $bannersPayload = $banners->map(function ($b) {
            return [
                'id' => $b->id,
                'title' => $b->title,
                'subtitle' => $b->subtitle ?? '',
                'badge_text' => $b->badge_text ?? '',
                'button_text' => $b->button_text ?? 'Belanja Sekarang',
                'button_url' => $b->button_url ?? '/shop',
                'bg_from' => $b->bg_from ?? '#065f46',
                'bg_to' => $b->bg_to ?? '#059669',
                'display_mode' => ($b->bg_from === 'poster' && !empty($b->image_path)) ? 'poster' : 'editorial',
                'sort_order' => (int) $b->sort_order,
                'start_date' => $b->start_date ? $b->start_date->format('Y-m-d') : '',
                'end_date' => $b->end_date ? $b->end_date->format('Y-m-d') : '',
                'is_active' => (bool) $b->is_active,
                'image_url' => $b->image_path ? '/storage/' . ltrim($b->image_path, '/') : '',
                'update_url' => route('admin.banners.update', $b),
            ];
        })->values();
    @endphp

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto"
         x-data="bannerManager({
             storeUrl: @js(route('admin.banners.store')),
             hasErrors: {{ $errors->any() ? 'true' : 'false' }},
             old: {
                 title: @js(old('title', '')),
                 subtitle: @js(old('subtitle', '')),
                 badge_text: @js(old('badge_text', '')),
                 button_text: @js(old('button_text', 'Belanja Sekarang')),
                 button_url: @js(old('button_url', '/shop')),
                 display_mode: @js(old('display_mode', 'editorial')),
                 bg_from: @js(old('bg_from', '#065f46')),
                 bg_to: @js(old('bg_to', '#059669')),
                 sort_order: @js(old('sort_order', 0)),
                 start_date: @js(old('start_date', '')),
                 end_date: @js(old('end_date', '')),
                 is_active: {{ old('is_active', true) ? 'true' : 'false' }}
             }
         })">

        @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium flex items-center gap-2">
            <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 p-3.5 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <div class="font-bold mb-1">Gagal menyimpan banner:</div>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- 1-Klik Preset Kampanye + Tombol Tambah --}}
        <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-4 mb-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Preset Kampanye Siap Pakai (1 Klik)</div>
                    <p class="text-xs text-slate-400">Klik salah satu preset untuk langsung mengisi judul, warna, dan link tujuan banner.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="applyPreset('jumat')"
                        class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition-colors">
                        Promo Jumat Berkah
                    </button>
                    <button type="button" @click="applyPreset('hampers')"
                        class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors">
                        Paket Haji &amp; Hampers
                    </button>
                    <button type="button" @click="applyPreset('grosir')"
                        class="px-3 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200 transition-colors">
                        Harga Grosir &amp; Per Dus
                    </button>
                    <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Tambah Banner
                    </button>
                </div>
            </div>
        </div>

        {{-- Add/Edit Form --}}
        <div id="banner-form-panel" x-show="showForm" x-transition class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 p-6 mb-6 shadow-sm" style="display: none;">
            <div class="flex items-center justify-between gap-3 mb-5">
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                    <svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span x-text="editingId ? 'Edit Banner Promo' : 'Tambah Banner Baru'"></span>
                </h3>
                <button type="button" @click="showForm = false" class="text-xs font-bold text-slate-400 hover:text-slate-600">Tutup</button>
            </div>

            {{-- Live Mini Preview --}}
            <div class="mb-5">
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pratinjau Tampilan di Shop</div>
                <template x-if="form.display_mode === 'poster'">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center" style="min-height: 150px;">
                        <template x-if="previewImageUrl">
                            <img :src="previewImageUrl" alt="Preview poster" class="w-full object-cover" style="max-height: 220px;">
                        </template>
                        <template x-if="!previewImageUrl">
                            <div class="p-6 text-center text-xs text-slate-500">
                                Mode <strong>Full Poster</strong>: Unggah poster Canva (rasio 16:6 / 1600×600 px). Poster akan tampil 100% tajam tanpa teks overlay.
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="form.display_mode !== 'poster'">
                    <div class="rounded-2xl overflow-hidden p-5 sm:p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4"
                         :style="`background: linear-gradient(135deg, ${form.bg_from || '#065f46'}, ${form.bg_to || '#059669'});`">
                        <div class="flex-1 min-w-0">
                            <div x-show="form.badge_text" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold mb-2" style="background: rgba(255,255,255,0.18);" x-text="form.badge_text"></div>
                            <div class="text-lg sm:text-xl font-bold leading-snug" x-text="form.title || 'Judul Banner Promo Anda'"></div>
                            <div x-show="form.subtitle" class="text-xs sm:text-sm opacity-90 mt-1" x-text="form.subtitle"></div>
                            <div class="mt-3">
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-white text-xs font-bold" :style="`color: ${form.bg_from || '#065f46'};`" x-text="form.button_text || 'Belanja Sekarang'"></span>
                            </div>
                        </div>
                        <template x-if="previewImageUrl">
                            <div class="w-full sm:w-44 h-28 rounded-xl overflow-hidden bg-white/10 border border-white/20 shrink-0">
                                <img :src="previewImageUrl" alt="Preview foto produk" class="w-full h-full object-cover">
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <form id="bannerForm" method="POST" enctype="multipart/form-data" :action="formAction">
                @csrf
                <template x-if="editingId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                {{-- Pilihan Mode Tampilan --}}
                <div class="mb-5">
                    <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Mode Tampilan Banner</label>
                    <input type="hidden" name="display_mode" :value="form.display_mode">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" @click="form.display_mode = 'editorial'"
                            class="text-left p-3.5 rounded-xl border transition-all"
                            :class="form.display_mode === 'editorial' ? 'border-emerald-600 bg-emerald-50/70 dark:bg-emerald-950/40' : 'border-slate-200 dark:border-dp-700 hover:border-slate-300'">
                            <div class="font-bold text-sm text-slate-800 dark:text-slate-100">Mode Editorial (Teks + Foto Tajam)</div>
                            <p class="text-xs text-slate-500 mt-0.5">Teks promo di kiri, foto produk/hampers tampil penuh &amp; tajam di kanan. Cocok tanpa desain grafis.</p>
                        </button>
                        <button type="button" @click="form.display_mode = 'poster'"
                            class="text-left p-3.5 rounded-xl border transition-all"
                            :class="form.display_mode === 'poster' ? 'border-emerald-600 bg-emerald-50/70 dark:bg-emerald-950/40' : 'border-slate-200 dark:border-dp-700 hover:border-slate-300'">
                            <div class="font-bold text-sm text-slate-800 dark:text-slate-100">Mode Full Poster (Desain Canva 100%)</div>
                            <p class="text-xs text-slate-500 mt-0.5">Menampilkan gambar poster penuh tanpa teks overlay. Seluruh poster bisa diklik menuju link tujuan.</p>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">
                            <span x-text="form.display_mode === 'poster' ? 'Nama / Alt Teks Poster *' : 'Judul Banner *'"></span>
                        </label>
                        <input name="title" type="text" required x-model="form.title" placeholder="Contoh: Promo Jumat Berkah — Kurma Sukari &amp; Ajwa" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div class="sm:col-span-2" x-show="form.display_mode === 'editorial'">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Subjudul</label>
                        <input name="subtitle" type="text" x-model="form.subtitle" placeholder="Keterangan singkat yang menjelaskan manfaat promo" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div x-show="form.display_mode === 'editorial'">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Label Badge (Opsional)</label>
                        <input name="badge_text" type="text" x-model="form.badge_text" placeholder="Contoh: Promo Spesial" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div x-show="form.display_mode === 'editorial'">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Teks Tombol</label>
                        <input name="button_text" type="text" x-model="form.button_text" placeholder="Belanja Sekarang" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Link Tujuan Saat Diklik</label>
                        <input name="button_url" type="text" x-model="form.button_url" placeholder="/shop?filter=promo atau /shop/hampers" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                        <p class="text-[11px] text-slate-400 mt-1">Tips: pakai <code>/shop?filter=promo</code>, <code>/shop?filter=grosir</code>, atau <code>/shop/hampers</code></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Urutan Tampil</label>
                        <input name="sort_order" type="number" x-model="form.sort_order" min="0" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div x-show="form.display_mode === 'editorial'">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Warna Gradien Mulai</label>
                        <div class="flex gap-2 items-center">
                            <input name="bg_from" type="color" x-model="form.bg_from" class="h-10 w-16 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="text" x-model="form.bg_from" placeholder="#065f46" class="flex-1 border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                        </div>
                    </div>

                    <div x-show="form.display_mode === 'editorial'">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Warna Gradien Akhir</label>
                        <div class="flex gap-2 items-center">
                            <input name="bg_to" type="color" x-model="form.bg_to" class="h-10 w-16 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="text" x-model="form.bg_to" placeholder="#059669" class="flex-1 border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Tanggal Mulai (Opsional)</label>
                        <input name="start_date" type="date" x-model="form.start_date" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">Tanggal Berakhir (Opsional)</label>
                        <input name="end_date" type="date" x-model="form.end_date" class="w-full border border-slate-200 dark:border-dp-600 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-dp-800 dark:text-white">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wider">
                            <span x-text="form.display_mode === 'poster' ? 'Gambar Poster Canva (Wajib, rekomendasi 1600×600 px, max 3MB)' : 'Foto Produk / Ilustrasi Sisi Kanan (Opsional, max 3MB)'"></span>
                        </label>
                        <input name="image" type="file" accept="image/*" @change="onFileChange($event)" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <template x-if="editingId && form.current_image_url && form.display_mode === 'editorial'">
                            <label class="inline-flex items-center gap-2 mt-2 text-xs text-red-600 font-semibold cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" class="rounded">
                                <span>Hapus gambar saat ini (gunakan teks &amp; warna saja)</span>
                            </label>
                        </template>
                    </div>

                    <div class="flex items-center gap-2">
                        <input name="is_active" type="checkbox" id="bannerActive" x-model="form.is_active" value="1" class="rounded">
                        <label for="bannerActive" class="text-sm font-medium text-slate-700 dark:text-slate-300">Tampilkan aktif di halaman /shop</label>
                    </div>
                </div>

                <div class="flex gap-3 mt-5">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors" x-text="editingId ? 'Simpan Perubahan' : 'Simpan Banner'"></button>
                    <button type="button" @click="showForm = false" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">Batal</button>
                </div>
            </form>
        </div>

        {{-- Banner List --}}
        @php
            $activeBannersCount = $banners->where('is_active', true)->count();
        @endphp
        <div class="bg-white dark:bg-dp-900 rounded-2xl border border-slate-200 dark:border-dp-700 overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-dp-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-200">Daftar Banner ({{ $banners->count() }})</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $activeBannersCount }} Aktif di /shop
                    </span>
                    @if($activeBannersCount > 1)
                        <span class="text-xs text-slate-500">Otomatis bergantian sebagai slider</span>
                    @else
                        <span class="text-xs text-slate-400">Anda bisa mengaktifkan lebih dari 1 banner sekaligus untuk slider</span>
                    @endif
                </div>

                @if($banners->isNotEmpty())
                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" @click="selectAll()" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                        Centang Semua
                    </button>
                    <button type="button" @click="clearSelection()" x-show="selectedIds.length > 0" style="display: none;" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                        Uncentang Semua
                    </button>
                    <form method="POST" action="{{ route('admin.banners.bulk-status') }}" x-show="selectedIds.length > 0" style="display: none;" class="inline-flex items-center gap-1.5">
                        @csrf
                        <template x-for="id in selectedIds" :key="'act-' + id">
                            <input type="hidden" name="banner_ids[]" :value="id">
                        </template>
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                            Aktifkan (<span x-text="selectedIds.length"></span>)
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.banners.bulk-status') }}" x-show="selectedIds.length > 0" style="display: none;" class="inline-flex items-center gap-1.5">
                        @csrf
                        <template x-for="id in selectedIds" :key="'deact-' + id">
                            <input type="hidden" name="banner_ids[]" :value="id">
                        </template>
                        <input type="hidden" name="is_active" value="0">
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-100 hover:bg-amber-200 text-amber-900 transition-colors">
                            Nonaktifkan (<span x-text="selectedIds.length"></span>)
                        </button>
                    </form>
                </div>
                @endif
            </div>

            @if($banners->isEmpty())
            <div class="text-center py-14 px-4 text-slate-400">
                <svg class="h-12 w-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                <p class="font-semibold text-slate-600 dark:text-slate-300">Belum ada banner promo.</p>
                <p class="text-xs mt-1">Klik salah satu tombol preset kampanye di atas atau unggah poster Canva Anda.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 dark:bg-dp-800 border-b border-slate-200 dark:border-dp-700">
                        <tr>
                            <th class="px-4 py-3 text-center w-10">
                                <input type="checkbox"
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer"
                                       :checked="banners.length > 0 && selectedIds.length === banners.length"
                                       @change="$event.target.checked ? selectAll() : clearSelection()"
                                       aria-label="Pilih semua banner">
                            </th>
                            <th class="px-4 py-3 text-left font-bold text-xs text-slate-500 uppercase tracking-wider">Preview</th>
                            <th class="px-4 py-3 text-left font-bold text-xs text-slate-500 uppercase tracking-wider">Judul &amp; Link</th>
                            <th class="px-4 py-3 text-center font-bold text-xs text-slate-500 uppercase tracking-wider">Mode</th>
                            <th class="px-4 py-3 text-center font-bold text-xs text-slate-500 uppercase tracking-wider">Periode</th>
                            <th class="px-4 py-3 text-center font-bold text-xs text-slate-500 uppercase tracking-wider">Urutan</th>
                            <th class="px-4 py-3 text-center font-bold text-xs text-slate-500 uppercase tracking-wider">Status (Klik Toggle)</th>
                            <th class="px-4 py-3 text-right font-bold text-xs text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-dp-700">
                        @foreach($banners as $idx => $banner)
                        @php
                            $isPoster = ($banner->bg_from === 'poster' && !empty($banner->image_path));
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-dp-800 transition-colors" :class="selectedIds.includes({{ $banner->id }}) ? 'bg-emerald-50/40 dark:bg-emerald-950/20' : ''">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox"
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer"
                                       :checked="selectedIds.includes({{ $banner->id }})"
                                       @change="toggleSelect({{ $banner->id }})"
                                       aria-label="Pilih banner {{ $banner->title }}">
                            </td>
                            <td class="px-4 py-3">
                                <div class="w-28 h-14 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200" style="background: {{ $isPoster ? '#f1f5f9' : 'linear-gradient(135deg, ' . ($banner->bg_from ?: '#065f46') . ', ' . ($banner->bg_to ?: '#059669') . ')' }};">
                                    @if($banner->image_path)
                                        <img src="/storage/{{ ltrim($banner->image_path, '/') }}" class="w-full h-full object-cover" alt="{{ $banner->title }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-white text-[11px] font-bold px-2 text-center">{{ Str::limit($banner->title, 24) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-800 dark:text-slate-100">{{ $banner->title }}</div>
                                @if($banner->subtitle)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ Str::limit($banner->subtitle, 56) }}</div>
                                @endif
                                <div class="text-[11px] text-emerald-700 dark:text-emerald-400 mt-0.5 font-mono">{{ $banner->button_url ?: '/shop' }}</div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($isPoster)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Full Poster</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">Editorial</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-slate-500">
                                @if($banner->start_date || $banner->end_date)
                                    {{ $banner->start_date?->format('d/m/Y') ?? '∞' }} — {{ $banner->end_date?->format('d/m/Y') ?? '∞' }}
                                @else
                                    <span class="text-slate-400">Selalu aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-xs font-mono">{{ $banner->sort_order }}</td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($banner->is_active)
                                        <button type="submit" title="Klik untuk nonaktifkan banner ini"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 hover:bg-emerald-200 text-emerald-800 transition-colors cursor-pointer">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Aktif
                                        </button>
                                    @else
                                        <button type="submit" title="Klik untuk aktifkan banner ini"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 transition-colors cursor-pointer">
                                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span> Nonaktif
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" @click="openEdit({{ $idx }})" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold transition-colors">Edit</button>
                                    <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold transition-colors">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <script type="application/json" id="admin-banners-json">{!! json_encode($bannersPayload, JSON_UNESCAPED_UNICODE) !!}</script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bannerManager', (cfg) => {
                let banners = [];
                try {
                    banners = JSON.parse(document.getElementById('admin-banners-json')?.textContent || '[]');
                } catch (e) {
                    banners = [];
                }

                const defaultForm = () => ({
                    title: '',
                    subtitle: '',
                    badge_text: '',
                    button_text: 'Belanja Sekarang',
                    button_url: '/shop',
                    display_mode: 'editorial',
                    bg_from: '#065f46',
                    bg_to: '#059669',
                    sort_order: 0,
                    start_date: '',
                    end_date: '',
                    is_active: true,
                    current_image_url: '',
                });

                const presets = {
                    jumat: {
                        title: 'Promo Jumat Berkah — Potongan Kurma Pilihan',
                        subtitle: 'Nikmati harga spesial dan bonus promo untuk pilihan kurma segar hari ini.',
                        badge_text: 'Promo Jumat Berkah',
                        button_text: 'Lihat Produk Promo',
                        button_url: '/shop?filter=promo',
                        display_mode: 'editorial',
                        bg_from: '#064e3b',
                        bg_to: '#0f766e',
                    },
                    hampers: {
                        title: 'Paket Oleh-Oleh Haji & Hampers Custom',
                        subtitle: 'Susun isi kurma, kacang arab, dan air zamzam sesuai anggaran dengan kemasan eksklusif.',
                        badge_text: 'Oleh-Oleh & Hampers',
                        button_text: 'Rakit Hampers Sekarang',
                        button_url: '/shop/hampers',
                        display_mode: 'editorial',
                        bg_from: '#14532d',
                        bg_to: '#92400e',
                    },
                    grosir: {
                        title: 'Belanja Grosir & Per Dus Lebih Hemat',
                        subtitle: 'Harga bertingkat otomatis untuk reseller, pengajian, dan kebutuhan acara keluarga.',
                        badge_text: 'Harga Grosir',
                        button_text: 'Lihat Katalog Grosir',
                        button_url: '/shop?filter=grosir',
                        display_mode: 'editorial',
                        bg_from: '#022c22',
                        bg_to: '#065f46',
                    },
                };

                return {
                    banners,
                    selectedIds: [],
                    showForm: Boolean(cfg.hasErrors),
                    editingId: null,
                    formAction: cfg.storeUrl,
                    localImagePreview: '',
                    form: cfg.hasErrors ? { ...defaultForm(), ...(cfg.old || {}) } : defaultForm(),

                    toggleSelect(id) {
                        if (this.selectedIds.includes(id)) {
                            this.selectedIds = this.selectedIds.filter(item => item !== id);
                        } else {
                            this.selectedIds = [...this.selectedIds, id];
                        }
                    },

                    selectAll() {
                        this.selectedIds = this.banners.map(b => b.id);
                    },

                    clearSelection() {
                        this.selectedIds = [];
                    },

                    get previewImageUrl() {
                        return this.localImagePreview || this.form.current_image_url || '';
                    },

                    openCreate() {
                        this.editingId = null;
                        this.formAction = cfg.storeUrl;
                        this.localImagePreview = '';
                        this.form = defaultForm();
                        this.showForm = true;
                        this.scrollToForm();
                    },

                    openEdit(index) {
                        const b = this.banners[index];
                        if (!b) return;
                        this.editingId = b.id;
                        this.formAction = b.update_url;
                        this.localImagePreview = '';
                        this.form = {
                            title: b.title || '',
                            subtitle: b.subtitle || '',
                            badge_text: b.badge_text || '',
                            button_text: b.button_text || 'Belanja Sekarang',
                            button_url: b.button_url || '/shop',
                            display_mode: b.display_mode || 'editorial',
                            bg_from: b.bg_from === 'poster' ? '#065f46' : (b.bg_from || '#065f46'),
                            bg_to: b.bg_to === 'poster' ? '#059669' : (b.bg_to || '#059669'),
                            sort_order: b.sort_order ?? 0,
                            start_date: b.start_date || '',
                            end_date: b.end_date || '',
                            is_active: Boolean(b.is_active),
                            current_image_url: b.image_url || '',
                        };
                        this.showForm = true;
                        this.scrollToForm();
                    },

                    applyPreset(key) {
                        const preset = presets[key];
                        if (!preset) return;
                        this.editingId = null;
                        this.formAction = cfg.storeUrl;
                        this.localImagePreview = '';
                        this.form = { ...defaultForm(), ...preset };
                        this.showForm = true;
                        this.scrollToForm();
                    },

                    onFileChange(event) {
                        const file = event.target?.files?.[0];
                        if (!file) {
                            this.localImagePreview = '';
                            return;
                        }
                        this.localImagePreview = URL.createObjectURL(file);
                    },

                    scrollToForm() {
                        this.$nextTick(() => {
                            document.getElementById('banner-form-panel')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        });
                    },
                };
            });
        });
    </script>
</x-app-layout>
