@extends('layouts.app')

@section('title', 'Repack Stok Cabang')

@section('content')
<style>
    .kasir-repack-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
        width: 100%;
    }
    @media (min-width: 1024px) {
        .kasir-repack-grid {
            grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
        }
    }
</style>
<div class="py-4 px-1 sm:px-4 max-w-7xl mx-auto space-y-6 w-full" x-data="kasirRepackState()">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Repack &amp; Pecah Stok Cabang</h1>
            <p class="text-slate-500 mt-1 text-sm">
                Pecah stok grosir/dus menjadi stok eceran khusus cabang
                <span class="font-bold text-emerald-700">{{ $myLocation?->name ?? $kasir->branch }}</span>
                sesuai rasio konversi resmi Admin.
            </p>
        </div>
        <a href="{{ route('kasir.dashboard') }}"
           class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-emerald-800 text-xs font-extrabold transition shadow-xs self-start">
            &larr; Kembali ke Kasir
        </a>
    </div>

    {{-- Guard Info Banner --}}
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-emerald-900 space-y-1">
            <div class="font-black uppercase tracking-wider text-emerald-800">Mode Repack Terkunci Aktif</div>
            <p class="font-medium text-emerald-800/90">
                Lokasi otomatis terkunci ke cabang Anda, produk tujuan &amp; hasil mengikuti aturan konversi Admin (tidak dapat diubah manual), dan HPP produk master tetap terlindungi.
            </p>
        </div>
        @if($myLocation)
            <span class="shrink-0 px-3 py-1.5 rounded-xl bg-white border border-emerald-200 text-xs font-extrabold text-emerald-800">
                Lokasi: {{ $myLocation->name }}
            </span>
        @endif
    </div>

    @if(!$myLocation)
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-5 text-sm font-bold">
            Lokasi cabang Anda ({{ $kasir->branch }}) tidak ditemukan atau sedang nonaktif di sistem stok. Hubungi Admin untuk mengaktifkan lokasi stok cabang ini.
        </div>
    @elseif($conversions->isEmpty())
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 text-sm font-bold">
            Belum ada aturan konversi produk yang terdaftar. Minta Admin mendaftarkan pasangan konversi (misal Dus ke Gram/Pcs) terlebih dahulu di menu <strong>Aturan Konversi Produk</strong>.
        </div>
    @else
        <div class="kasir-repack-grid items-start">

            {{-- Left: Registered Conversion Rules Selector --}}
            <div class="w-full bg-white border border-slate-100 rounded-3xl p-5 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-extrabold text-slate-800 text-base">1. Pilih Pasangan Konversi Resmi</h2>
                        <p class="text-xs text-slate-400">Hanya pasangan produk yang terdaftar di Admin yang dapat dipecah kasir.</p>
                    </div>
                    <span class="text-[11px] font-bold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg self-start">
                        {{ $conversions->count() }} Aturan Aktif
                    </span>
                </div>

                <div class="relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Cari nama produk sumber atau hasil eceran..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm font-semibold border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>

                <div class="overflow-y-auto space-y-2.5 pr-1" style="max-height: 520px;">
                    <template x-if="filteredConversions.length === 0">
                        <div class="py-10 text-center text-sm font-semibold text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                            Tidak ada aturan konversi yang cocok dengan pencarian Anda.
                        </div>
                    </template>

                    <template x-for="conv in filteredConversions" :key="conv.id">
                        <button type="button"
                                @click="selectConversion(conv)"
                                :class="selected && selected.id === conv.id ? 'border-emerald-500 bg-emerald-50 shadow-sm' : 'border-slate-200 bg-white hover:border-emerald-300 hover:bg-slate-50'"
                                class="w-full text-left p-4 rounded-2xl border transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-extrabold text-sm text-slate-900" x-text="conv.source_name"></span>
                                    <span class="text-xs font-bold text-slate-400">&rarr;</span>
                                    <span class="font-extrabold text-sm text-emerald-700" x-text="conv.target_name"></span>
                                </div>
                                <div class="text-xs font-semibold text-slate-500 flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold"
                                          x-text="'1 ' + conv.source_unit + ' = ' + formatNum(conv.conversion_rate) + ' ' + conv.target_unit"></span>
                                </div>
                            </div>

                            <div class="text-left sm:text-right shrink-0 space-y-0.5">
                                <div class="text-xs font-bold"
                                     :class="conv.source_stock > 0 ? 'text-emerald-700' : 'text-rose-600'"
                                     x-text="'Stok Sumber: ' + formatNum(conv.source_stock) + ' ' + conv.source_unit"></div>
                                <div class="text-[11px] font-semibold text-slate-500"
                                     x-text="'Stok Hasil: ' + formatNum(conv.target_stock) + ' ' + conv.target_unit"></div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Right: Execution Form --}}
            <div class="w-full bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-5 sticky top-6">
                <div>
                    <h2 class="font-extrabold text-slate-800 text-base">2. Jumlah yang Dipecah</h2>
                    <p class="text-xs text-slate-400">Hasil stok target dihitung otomatis dan terkunci sesuai rasio konversi.</p>
                </div>

                <template x-if="!selected">
                    <div class="py-12 text-center text-sm font-semibold text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                        Pilih salah satu pasangan produk di sebelah kiri terlebih dahulu.
                    </div>
                </template>

                <template x-if="selected">
                    <form @submit.prevent="submitRepack()" class="space-y-4">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500 font-semibold">Bahan Baku (Sumber):</span>
                                <span class="font-extrabold text-slate-900" x-text="selected.source_name"></span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500 font-semibold">Stok Tersedia di Cabang:</span>
                                <span class="font-extrabold"
                                      :class="selected.source_stock > 0 ? 'text-emerald-700' : 'text-rose-600'"
                                      x-text="formatNum(selected.source_stock) + ' ' + selected.source_unit"></span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500 font-semibold">Rasio Resmi (Terkunci):</span>
                                <span class="font-extrabold text-emerald-800"
                                      x-text="'1 ' + selected.source_unit + ' = ' + formatNum(selected.conversion_rate) + ' ' + selected.target_unit"></span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                                Jumlah Sumber Dibuka (<span x-text="selected.source_unit"></span>) *
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0.01"
                                   :max="selected.source_stock"
                                   x-model="sourceQty"
                                   placeholder="Misal: 1"
                                   class="w-full py-3 px-4 text-lg font-extrabold text-center border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                            <div class="grid grid-cols-4 gap-1.5 mt-2">
                                <button type="button" @click="sourceQty = 0.5" class="py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 text-xs font-bold border border-slate-200">0.5</button>
                                <button type="button" @click="sourceQty = 1" class="py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 text-xs font-bold border border-slate-200">1</button>
                                <button type="button" @click="sourceQty = 2" class="py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 text-xs font-bold border border-slate-200">2</button>
                                <button type="button" @click="sourceQty = 5" class="py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 text-xs font-bold border border-slate-200">5</button>
                            </div>
                        </div>

                        {{-- Locked Result Preview --}}
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="font-bold text-emerald-800">Hasil Stok Masuk (Terkunci):</span>
                                <span class="text-base font-black text-emerald-800"
                                      x-text="'+' + formatNum(computedTargetQty) + ' ' + selected.target_unit"></span>
                            </div>
                            <div class="flex justify-between text-[11px] font-semibold text-slate-600">
                                <span x-text="selected.target_name"></span>
                                <span x-text="'Stok jadi: ' + formatNum(selected.target_stock + computedTargetQty) + ' ' + selected.target_unit"></span>
                            </div>
                            <div class="flex justify-between text-[11px] font-semibold text-slate-600">
                                <span>Sisa Stok Sumber:</span>
                                <span :class="remainingSourceStock < 0 ? 'text-rose-600 font-bold' : ''"
                                      x-text="formatNum(remainingSourceStock) + ' ' + selected.source_unit"></span>
                            </div>
                        </div>

                        <template x-if="remainingSourceStock < 0">
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-700">
                                Jumlah melebihi stok sumber yang tersedia di cabang Anda.
                            </div>
                        </template>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Catatan (Opsional)</label>
                            <input type="text"
                                   x-model="notes"
                                   placeholder="Contoh: Pecah stok untuk etalase sore"
                                   class="w-full py-2.5 px-3.5 text-sm font-semibold border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <button type="submit"
                                :disabled="isSubmitting || computedTargetQty <= 0 || remainingSourceStock < 0 || selected.source_stock <= 0"
                                class="w-full py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white font-extrabold text-sm shadow-md transition">
                            <span x-text="isSubmitting ? 'Memproses Repack...' : 'Proses Repack Sekarang'"></span>
                        </button>
                    </form>
                </template>
            </div>
        </div>

        {{-- Recent Repack Logs for Branch --}}
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-extrabold text-slate-800 text-base">Riwayat Repack Terbaru ({{ $myLocation->name }})</h2>
                <p class="text-xs text-slate-400">Menampilkan 15 proses pemecahan stok terakhir di cabang ini.</p>
            </div>

            @if($recentRepacks->isEmpty())
                <div class="py-12 text-center text-sm font-semibold text-slate-400">
                    Belum ada riwayat repack di cabang ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-black text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Kode</th>
                                <th class="py-3 px-4">Produk Sumber</th>
                                <th class="py-3 px-4">Produk Hasil</th>
                                <th class="py-3 px-4">Petugas</th>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                            @foreach($recentRepacks as $rep)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 font-mono font-extrabold text-emerald-700">{{ $rep->repack_code }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $rep->sourceProduct?->name }}</div>
                                        <div class="text-rose-600 font-extrabold">
                                            -{{ number_format($rep->source_quantity, 2, ',', '.') }} {{ $rep->sourceProduct?->price_unit }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @foreach($rep->items as $it)
                                            <div class="font-bold text-slate-900">{{ $it->targetProduct?->name }}</div>
                                            <div class="text-emerald-700 font-extrabold">
                                                +{{ number_format($it->target_quantity, 2, ',', '.') }} {{ $it->targetProduct?->price_unit }}
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="text-slate-800">{{ $rep->creator?->name ?? '-' }}</div>
                                        <div class="text-[10px] uppercase text-slate-400">{{ $rep->creator?->role ?? '' }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $rep->created_at?->translatedFormat('d M Y H:i') }}</td>
                                    <td class="py-3 px-4 text-slate-500">{{ $rep->notes ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>

<script type="application/json" id="kasir-conversions-data">@json($conversions)</script>
<script>
function kasirRepackState() {
    return {
        search: '',
        conversions: JSON.parse(document.getElementById('kasir-conversions-data')?.textContent || '[]'),
        selected: null,
        sourceQty: '1',
        notes: '',
        isSubmitting: false,

        get filteredConversions() {
            const q = (this.search || '').trim().toLowerCase();
            if (!q) return this.conversions;
            return this.conversions.filter(c =>
                String(c.source_name || '').toLowerCase().includes(q) ||
                String(c.target_name || '').toLowerCase().includes(q) ||
                String(c.source_sku || '').toLowerCase().includes(q) ||
                String(c.target_sku || '').toLowerCase().includes(q)
            );
        },

        get parsedSourceQty() {
            const val = parseFloat(this.sourceQty);
            return isNaN(val) || val <= 0 ? 0 : val;
        },

        get computedTargetQty() {
            if (!this.selected || this.parsedSourceQty <= 0) return 0;
            return Math.round(this.parsedSourceQty * parseFloat(this.selected.conversion_rate || 0) * 10000) / 10000;
        },

        get remainingSourceStock() {
            if (!this.selected) return 0;
            return Math.round((parseFloat(this.selected.source_stock || 0) - this.parsedSourceQty) * 10000) / 10000;
        },

        selectConversion(conv) {
            this.selected = conv;
            this.sourceQty = conv.source_stock >= 1 ? '1' : '';
            this.notes = '';
        },

        formatNum(val) {
            const n = parseFloat(val || 0);
            if (isNaN(n)) return '0';
            return n.toLocaleString('id-ID', { maximumFractionDigits: 4 });
        },

        async submitRepack() {
            if (this.isSubmitting || !this.selected || this.parsedSourceQty <= 0) return;
            this.isSubmitting = true;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const res = await fetch('/kasir/repack', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        conversion_id: this.selected.id,
                        source_quantity: this.parsedSourceQty,
                        notes: this.notes ? this.notes.trim() : null
                    })
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    if (typeof window.showToast === 'function') {
                        window.showToast(data.message || 'Gagal memproses repack.', 'error');
                    } else {
                        alert(data.message || 'Gagal memproses repack.');
                    }
                    return;
                }

                if (typeof window.showToast === 'function') {
                    window.showToast(data.message || 'Repack berhasil diproses!', 'success');
                }
                setTimeout(() => window.location.reload(), 650);
            } catch (e) {
                console.error(e);
                if (typeof window.showToast === 'function') {
                    window.showToast('Terjadi kesalahan jaringan saat memproses repack.', 'error');
                }
            } finally {
                this.isSubmitting = false;
            }
        }
    };
}
</script>
@endsection
