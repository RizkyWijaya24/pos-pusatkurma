@extends('layouts.app')

@section('title', 'Biaya Tetap, Sewa & Gaji Karyawan')

@section('content')
@php
    $mappedExpenses = $expenses->map(function ($exp) {
        return [
            'id' => $exp->id,
            'name' => $exp->name,
            'category' => $exp->category,
            'branch' => $exp->branch ?? '',
            'allocation_mode' => $exp->allocation_mode ?? 'split_even',
            'billing_cycle' => $exp->billing_cycle ?? 'monthly',
            'amount' => (int) $exp->amount,
            'monthly_equivalent' => round($exp->monthly_equivalent),
            'effective_start' => $exp->effective_start?->format('Y-m-d') ?? now()->startOfMonth()->format('Y-m-d'),
            'effective_end' => $exp->effective_end?->format('Y-m-d') ?? '',
            'is_active' => (bool) $exp->is_active,
            'notes' => $exp->notes ?? '',
        ];
    })->values();
@endphp

<script type="application/json" id="fixed-expenses-data">@json($mappedExpenses)</script>

<div x-data="fixedExpensesPage()" class="flex flex-col gap-6 max-w-full overflow-hidden">

    {{-- Header --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-purple-100">
                Biaya Tetap, Sewa &amp; Gaji Karyawan
            </h1>
            <p class="text-slate-400 dark:text-purple-400 mt-1 text-sm font-medium leading-relaxed">
                Catat biaya rutin seperti sewa ruko/gudang, gaji karyawan, listrik, internet, dan biaya tetap lainnya agar <strong>Total Profit Bersih</strong> di Dashboard Owner mencerminkan laba bersih riil (otomatis diprorata di mode Harian, Mingguan, Bulanan, &amp; Tahunan).
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('owner.dashboard') }}"
               class="px-4 py-2.5 bg-white hover:bg-slate-50 dark:bg-dp-800 text-slate-700 dark:text-purple-200 border border-slate-200 dark:border-dp-700 rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-sm">
                &larr; Dashboard Owner
            </a>
            <button type="button"
                    @click="openCreateModal()"
                    @if(!$tableReady) disabled @endif
                    class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-md transition active:scale-95 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Biaya Tetap</span>
            </button>
        </div>
    </div>

    @if(!$tableReady)
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-semibold">
            Tabel <code>fixed_expenses</code> belum dimigrasi di database server. Jalankan migrasi terlebih dahulu melalui menu
            <a href="{{ route('owner.system-repair') }}" class="underline font-extrabold">Kesehatan &amp; Self-Repair</a> (atau <code>php artisan migrate --force</code>).
        </div>
    @endif

    {{-- Summary KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-dp-800 rounded-3xl p-5 border border-slate-100 dark:border-dp-700 shadow-sm">
            <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Estimasi Beban Bulan Ini</span>
            <div class="text-2xl font-black text-slate-800 dark:text-purple-100 mt-1" x-text="formatRupiah({{ (int) $thisMonthTotal }})"></div>
            <span class="text-xs font-semibold text-slate-400">Otomatis memotong Profit Bersih bulanan</span>
        </div>
        <div class="bg-white dark:bg-dp-800 rounded-3xl p-5 border border-slate-100 dark:border-dp-700 shadow-sm">
            <span class="text-[11px] font-black uppercase tracking-wider text-amber-600">Beban Prorata Harian (Hari Ini)</span>
            <div class="text-2xl font-black text-amber-700 mt-1" x-text="formatRupiah({{ (int) $dailyEstimate }})"></div>
            <span class="text-xs font-semibold text-slate-400">Porsi biaya tetap per hari berjalan</span>
        </div>
        <div class="bg-white dark:bg-dp-800 rounded-3xl p-5 border border-slate-100 dark:border-dp-700 shadow-sm">
            <span class="text-[11px] font-black uppercase tracking-wider text-emerald-700">Pos Biaya Aktif</span>
            <div class="text-2xl font-black text-emerald-700 mt-1" x-text="items.filter(i => i.is_active).length + ' Pos Biaya'"></div>
            <span class="text-xs font-semibold text-slate-400">Dari total <span x-text="items.length"></span> data tersimpan</span>
        </div>
    </div>

    {{-- Fixed Expenses Table --}}
    <div class="bg-white dark:bg-dp-800 rounded-3xl border border-slate-100 dark:border-dp-700 shadow-md overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-slate-100 dark:divide-dp-700 text-left text-sm">
                <thead class="bg-slate-50 dark:bg-dp-900/60 font-bold text-slate-500 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama &amp; Kategori</th>
                        <th class="px-6 py-4">Cabang / Alokasi</th>
                        <th class="px-6 py-4">Siklus Tagihan</th>
                        <th class="px-6 py-4 text-right">Nominal Input</th>
                        <th class="px-6 py-4 text-right">Ekuivalen / Bulan</th>
                        <th class="px-6 py-4">Periode Berlaku</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-dp-700 font-semibold text-slate-700 dark:text-purple-100">
                    <template x-if="items.length === 0">
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400 font-semibold">
                                Belum ada biaya tetap (sewa/gaji/utilitas) tercatat. Klik <strong>Tambah Biaya Tetap</strong> untuk mulai mencatat.
                            </td>
                        </tr>
                    </template>

                    <template x-for="item in items" :key="item.id">
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-dp-700/30 transition" :class="!item.is_active ? 'opacity-60' : ''">
                            <td class="px-6 py-4">
                                <div class="font-extrabold text-slate-800 dark:text-purple-100" x-text="item.name"></div>
                                <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400" x-text="item.category"></div>
                                <template x-if="item.notes">
                                    <div class="text-[11px] text-slate-400 mt-0.5" x-text="item.notes"></div>
                                </template>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-bold text-slate-800 dark:text-purple-100 block" x-text="item.branch || 'Pusat / Semua Cabang'"></span>
                                <template x-if="!item.branch">
                                    <span class="text-[10px] text-slate-400" x-text="item.allocation_mode === 'split_even' ? 'Dibagi rata saat filter cabang' : 'Hanya muncul di Semua Cabang'"></span>
                                </template>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="px-2.5 py-1 rounded-full font-bold border"
                                      :class="item.billing_cycle === 'monthly' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : (item.billing_cycle === 'yearly' ? 'bg-indigo-50 text-indigo-800 border-indigo-200' : 'bg-amber-50 text-amber-800 border-amber-200')"
                                      x-text="cycleLabel(item.billing_cycle)"></span>
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-slate-900 dark:text-purple-100 whitespace-nowrap" x-text="formatRupiah(item.amount)"></td>
                            <td class="px-6 py-4 text-right font-bold text-teal-700 dark:text-emerald-400 whitespace-nowrap" x-text="formatRupiah(item.billing_cycle === 'yearly' ? Math.round(item.amount / 12) : item.amount)"></td>
                            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                <span x-text="item.effective_start"></span>
                                <span x-text="item.effective_end ? (' s/d ' + item.effective_end) : ' — Berlanjut'"></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button type="button"
                                        @click="toggleItem(item)"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-black border transition cursor-pointer"
                                        :class="item.is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'"
                                        x-text="item.is_active ? 'Aktif' : 'Nonaktif'">
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button"
                                            @click="openEditModal(item)"
                                            class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold transition">
                                        Edit
                                    </button>
                                    <button type="button"
                                            @click="deleteItem(item)"
                                            class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pengeluaran Operasional Insidental (Kertas Print, Plastik, Lakban, dll.) --}}
    <div class="bg-white dark:bg-dp-800 rounded-3xl border border-slate-100 dark:border-dp-700 shadow-sm overflow-hidden"
         x-data="{
             showOpModal: false,
             opSaving: false,
             opForm: {
                 category: 'Perlengkapan Toko',
                 description: '',
                 amount: '',
                 branch: '{{ $branches->first() ?? 'Cabang Rumah' }}',
                 expense_date: '{{ now('Asia/Jakarta')->format('Y-m-d') }}'
             },
             async saveOpExpense() {
                 if (this.opSaving) return;
                 if (!this.opForm.description.trim() || !this.opForm.amount || Number(this.opForm.amount) <= 0) {
                     alert('Keterangan dan nominal wajib diisi.');
                     return;
                 }
                 this.opSaving = true;
                 try {
                     const res = await fetch('{{ route('owner.expenses.store') }}', {
                         method: 'POST',
                         headers: {
                             'Content-Type': 'application/json',
                             'Accept': 'application/json',
                             'X-CSRF-TOKEN': '{{ csrf_token() }}'
                         },
                         body: JSON.stringify(this.opForm)
                     });
                     const data = await res.json();
                     if (res.ok && data.success) {
                         location.reload();
                     } else {
                         alert(data.message || 'Gagal menyimpan pengeluaran.');
                     }
                 } catch (e) {
                     alert('Terjadi kesalahan jaringan.');
                 } finally {
                     this.opSaving = false;
                 }
             },
             async deleteOpExpense(id) {
                 if (!confirm('Hapus pengeluaran operasional ini?')) return;
                 try {
                     const res = await fetch('{{ url('owner/expenses') }}/' + id, {
                         method: 'DELETE',
                         headers: {
                             'Accept': 'application/json',
                             'X-CSRF-TOKEN': '{{ csrf_token() }}'
                         }
                     });
                     const data = await res.json();
                     if (res.ok && data.success) {
                         location.reload();
                     } else {
                         alert(data.message || 'Gagal menghapus pengeluaran.');
                     }
                 } catch (e) {
                     alert('Terjadi kesalahan jaringan.');
                 }
             }
         }">
        <div class="p-5 border-b border-slate-100 dark:border-dp-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-800 dark:text-purple-100">
                    Pengeluaran Operasional Harian / Insidental (Bulan Ini)
                </h2>
                <p class="text-xs text-slate-400 font-medium mt-0.5">
                    Catat pengeluaran seperti beli kertas print, plastik, lakban, bensin, dll. Otomatis memotong Profit Bersih di Dashboard &amp; Laporan Bulanan.
                    Total bulan ini: <strong class="text-rose-600">Rp {{ number_format($operationalTotalMonth ?? 0, 0, ',', '.') }}</strong>
                </p>
            </div>
            <button type="button"
                    @click="showOpModal = true"
                    class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-sm transition shrink-0">
                + Catat Pengeluaran Operasional
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 dark:bg-dp-900/40 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-dp-700">
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">Cabang</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-dp-700 text-sm">
                    @forelse($operationalExpenses as $op)
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-dp-700/30">
                            <td class="px-5 py-3 text-xs font-semibold text-slate-500 whitespace-nowrap">{{ $op->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-xs font-bold text-emerald-700">{{ $op->category }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-700 dark:text-purple-100">{{ $op->description }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $op->branch }}</td>
                            <td class="px-4 py-3 text-xs font-extrabold text-rose-600 text-right whitespace-nowrap">Rp {{ number_format($op->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" @click="deleteOpExpense({{ $op->id }})" class="text-xs font-bold text-rose-500 hover:text-rose-700">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400 font-medium">
                                Belum ada pengeluaran operasional insidental tercatat bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modal Input Pengeluaran Operasional --}}
        <div x-show="showOpModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-sm" style="display: none;">
            <div class="bg-white dark:bg-dp-800 rounded-3xl p-6 w-full max-w-md border border-slate-100 dark:border-dp-700 shadow-2xl space-y-4" @click.away="showOpModal = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-base">Catat Pengeluaran Operasional</h3>
                    <button type="button" @click="showOpModal = false" class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kategori</label>
                        <select x-model="opForm.category" class="w-full border-slate-200 rounded-xl text-sm font-bold">
                            <option value="Perlengkapan Toko">Perlengkapan Toko (Kertas Print, Plastik, Lakban)</option>
                            <option value="Transportasi & Kurir">Transportasi &amp; Kurir</option>
                            <option value="Konsumsi & Lainnya">Konsumsi &amp; Lainnya</option>
                            <option value="Perawatan & Servis">Perawatan &amp; Servis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan *</label>
                        <input type="text" x-model="opForm.description" placeholder="Contoh: Beli kertas print thermal 5 roll" class="w-full border-slate-200 rounded-xl text-sm font-bold">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nominal (Rp) *</label>
                            <input type="number" min="1" x-model="opForm.amount" placeholder="50000" class="w-full border-slate-200 rounded-xl text-sm font-extrabold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" x-model="opForm.expense_date" class="w-full border-slate-200 rounded-xl text-sm font-bold">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Cabang</label>
                        <select x-model="opForm.branch" class="w-full border-slate-200 rounded-xl text-sm font-bold">
                            @foreach($branches as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                            <option value="Pusat">Pusat</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="showOpModal = false" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-xs uppercase">Batal</button>
                    <button type="button" @click="saveOpExpense()" :disabled="opSaving" class="flex-1 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white rounded-xl font-extrabold text-xs uppercase">
                        <span x-show="!opSaving">Simpan</span>
                        <span x-show="opSaving">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <div x-show="showModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-sm"
         style="display: none;"
         @keydown.escape.window="showModal = false">

        <div class="bg-white dark:bg-dp-800 rounded-3xl p-6 w-full max-w-lg border border-slate-100 dark:border-dp-700 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto"
             @click.away="showModal = false">

            <div class="flex items-center justify-between border-b border-slate-100 dark:border-dp-700 pb-3">
                <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-lg" x-text="form.id ? 'Edit Biaya Tetap' : 'Tambah Biaya Tetap (Sewa/Gaji)'"></h3>
                <button type="button" @click="showModal = false" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="space-y-3.5 text-sm">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Biaya *</label>
                    <input type="text" x-model="form.name" placeholder="Contoh: Gaji Karyawan Toko / Sewa Ruko Cianjur"
                           class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Kategori</label>
                        <select x-model="form.category" class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Siklus Pembayaran</label>
                        <select x-model="form.billing_cycle" class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="monthly">Bulanan (Rutin Tiap Bulan)</option>
                            <option value="yearly">Tahunan (Prorata per Bulan)</option>
                            <option value="one_time">Sekali Bayar (Bulan Tertentu)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nominal (Rp) *</label>
                        <input type="number" min="1" x-model="form.amount" placeholder="Contoh: 3500000"
                               class="w-full border-slate-200 rounded-xl text-sm font-extrabold focus:border-emerald-500 focus:ring-emerald-500">
                        <span class="text-[11px] font-semibold text-teal-700 mt-0.5 block" x-show="form.amount > 0"
                              x-text="form.billing_cycle === 'yearly' ? ('Prorata ≈ ' + formatRupiah(Math.round(form.amount / 12)) + ' / bulan') : ('Prorata harian ≈ ' + formatRupiah(Math.round(form.amount / 30)) + ' / hari')"></span>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Cabang</label>
                        <select x-model="form.branch" class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Pusat / Semua Cabang</option>
                            @foreach($branches as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <template x-if="!form.branch">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alokasi Saat Filter 1 Cabang</label>
                        <select x-model="form.allocation_mode" class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="split_even">Bagi Rata ke Cabang Aktif (Direkomendasikan)</option>
                            <option value="center_only">Hanya Dihitung di Mode Semua Cabang</option>
                        </select>
                    </div>
                </template>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Mulai Berlaku *</label>
                        <input type="date" x-model="form.effective_start"
                               class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Berakhir (Opsional)</label>
                        <input type="date" x-model="form.effective_end"
                               class="w-full border-slate-200 rounded-xl text-sm font-bold focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Catatan (Opsional)</label>
                    <input type="text" x-model="form.notes" placeholder="Misal: Kontrak ruko periode Nov 2026 - Nov 2027"
                           class="w-full border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" @click="showModal = false" class="py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl font-bold text-xs transition">
                    Batal
                </button>
                <button type="button"
                        @click="submitForm()"
                        :disabled="isSubmitting"
                        class="py-3 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white rounded-2xl font-extrabold text-xs shadow-md transition">
                    <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Biaya Tetap'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function fixedExpensesPage() {
    return {
        items: JSON.parse(document.getElementById('fixed-expenses-data').textContent || '[]'),
        showModal: false,
        isSubmitting: false,
        form: {
            id: null,
            name: '',
            category: 'Sewa & Gedung',
            branch: '',
            allocation_mode: 'split_even',
            billing_cycle: 'monthly',
            amount: '',
            effective_start: '{{ now()->startOfMonth()->format("Y-m-d") }}',
            effective_end: '',
            notes: '',
        },

        csrf() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        },

        toast(msg, type = 'success') {
            if (window.showToast) {
                window.showToast(msg, type);
            } else {
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: msg, type } }));
            }
        },

        formatRupiah(n) {
            return 'Rp ' + Math.round(Number(n || 0)).toLocaleString('id-ID');
        },

        cycleLabel(c) {
            if (c === 'yearly') return 'Tahunan (Prorata)';
            if (c === 'one_time') return 'Sekali Bayar';
            return 'Bulanan';
        },

        openCreateModal() {
            this.form = {
                id: null,
                name: '',
                category: 'Sewa & Gedung',
                branch: '',
                allocation_mode: 'split_even',
                billing_cycle: 'monthly',
                amount: '',
                effective_start: '{{ now()->startOfMonth()->format("Y-m-d") }}',
                effective_end: '',
                notes: '',
            };
            this.showModal = true;
        },

        openEditModal(item) {
            this.form = {
                id: item.id,
                name: item.name,
                category: item.category,
                branch: item.branch || '',
                allocation_mode: item.allocation_mode || 'split_even',
                billing_cycle: item.billing_cycle || 'monthly',
                amount: item.amount,
                effective_start: item.effective_start,
                effective_end: item.effective_end || '',
                notes: item.notes || '',
            };
            this.showModal = true;
        },

        async submitForm() {
            if (this.isSubmitting) return;
            if (!this.form.name.trim() || !this.form.amount || Number(this.form.amount) <= 0) {
                this.toast('Nama biaya dan nominal wajib diisi.', 'warning');
                return;
            }
            this.isSubmitting = true;
            const isEdit = Boolean(this.form.id);
            const url = isEdit
                ? ('{{ url("owner/fixed-expenses") }}/' + this.form.id)
                : '{{ route("owner.fixed-expenses.store") }}';
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name: this.form.name.trim(),
                        category: this.form.category,
                        branch: this.form.branch || null,
                        allocation_mode: this.form.branch ? 'split_even' : (this.form.allocation_mode || 'split_even'),
                        billing_cycle: this.form.billing_cycle,
                        amount: parseInt(this.form.amount, 10),
                        effective_start: this.form.effective_start,
                        effective_end: this.form.effective_end || null,
                        notes: this.form.notes ? this.form.notes.trim() : null,
                    })
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    this.toast(data.message || 'Gagal menyimpan data biaya tetap.', 'error');
                    return;
                }
                this.toast(data.message, 'success');
                this.showModal = false;
                setTimeout(() => location.reload(), 400);
            } catch (e) {
                this.toast('Terjadi kesalahan jaringan.', 'error');
            } finally {
                this.isSubmitting = false;
            }
        },

        async toggleItem(item) {
            try {
                const res = await fetch('{{ url("owner/fixed-expenses") }}/' + item.id + '/toggle', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    item.is_active = data.is_active;
                    this.toast(data.message, 'success');
                }
            } catch (e) {
                this.toast('Gagal mengubah status.', 'error');
            }
        },

        async deleteItem(item) {
            if (!confirm('Hapus pos biaya "' + item.name + '"?')) return;
            try {
                const res = await fetch('{{ url("owner/fixed-expenses") }}/' + item.id, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    this.items = this.items.filter(i => i.id !== item.id);
                    this.toast(data.message, 'success');
                }
            } catch (e) {
                this.toast('Gagal menghapus data.', 'error');
            }
        }
    };
}
</script>
@endsection
