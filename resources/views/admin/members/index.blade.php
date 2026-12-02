<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Manajemen Member &amp; Loyalty</h2>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Kelola member retail &amp; reseller lintas cabang, pantau saldo poin, dan gabungkan akun duplikat</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.loyalty-settings.edit') }}"
                   class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-emerald-800 text-xs font-extrabold transition shadow-xs">
                    Pengaturan Loyalty
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ showAddModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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
                    Tabel database member (`members`) belum tersedia. Silakan jalankan migrasi database (`php artisan migrate --force`) atau menu Perbaikan Sistem terlebih dahulu.
                </div>
            @else
                <!-- KPI Summary -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Member</span>
                        <div class="text-2xl font-black text-slate-800 mt-1">{{ number_format($stats['total_members']) }}</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Member Retail</span>
                        <div class="text-2xl font-black text-emerald-800 mt-1">{{ number_format($stats['retail_count']) }}</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Member Reseller</span>
                        <div class="text-2xl font-black text-amber-800 mt-1">{{ number_format($stats['reseller_count']) }}</div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                        <span class="text-[11px] font-bold text-teal-600 uppercase tracking-wider">Poin Beredar Aktif</span>
                        <div class="text-2xl font-black text-teal-800 mt-1">{{ number_format($stats['active_points'], 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- Filters & Add Button -->
                <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-4 justify-between items-stretch lg:items-center">
                    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-col sm:flex-row flex-wrap gap-3 flex-1">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari No. WA (08 / 628), Nama, atau Kode Member..."
                               style="min-width: 240px;"
                               class="flex-1 py-2.5 px-3.5 text-sm font-semibold border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">

                        <select name="tier" class="py-2.5 px-3.5 text-sm font-semibold border border-slate-200 rounded-xl bg-slate-50 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="all" {{ $tierFilter === 'all' ? 'selected' : '' }}>Semua Tier</option>
                            <option value="retail" {{ $tierFilter === 'retail' ? 'selected' : '' }}>Retail (Poin Loyalty)</option>
                            <option value="reseller" {{ $tierFilter === 'reseller' ? 'selected' : '' }}>Reseller (Harga Grosir)</option>
                        </select>

                        <select name="branch" class="py-2.5 px-3.5 text-sm font-semibold border border-slate-200 rounded-xl bg-slate-50 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="all" {{ $branchFilter === 'all' ? 'selected' : '' }}>Semua Cabang Daftar</option>
                            @foreach($branches as $b)
                                <option value="{{ $b }}" {{ $branchFilter === $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-extrabold transition">
                            Filter
                        </button>
                    </form>

                    <button type="button"
                            @click="showAddModal = true"
                            class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-extrabold transition shadow-sm shrink-0">
                        + Tambah Member Baru
                    </button>
                </div>

                <!-- Member Table -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-black text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-4">Member</th>
                                    <th class="py-3.5 px-4">WhatsApp</th>
                                    <th class="py-3.5 px-4 text-center">Tier</th>
                                    <th class="py-3.5 px-4 text-right">Saldo Poin</th>
                                    <th class="py-3.5 px-4 text-center">Transaksi</th>
                                    <th class="py-3.5 px-4">Cabang Daftar</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                                @forelse($members as $m)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="font-extrabold text-slate-900">{{ $m->name }}</div>
                                            <div class="text-[11px] font-mono text-slate-400">{{ $m->member_code }} &bull; Ref: {{ $m->referral_code ?? '-' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-slate-700">{{ $m->phone_normalized }}</td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($m->tier === 'reseller')
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-800">Reseller</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800">Retail</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-black {{ $m->tier === 'retail' ? 'text-emerald-700' : 'text-slate-400' }}">
                                            {{ $m->tier === 'retail' ? number_format($m->points_balance, 0, ',', '.') . ' poin' : '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-center">{{ number_format($m->transactions_count) }}x</td>
                                        <td class="py-3.5 px-4 text-slate-500">{{ $m->registered_branch ?? '-' }}</td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($m->is_active)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <a href="{{ route('admin.members.show', $m) }}"
                                               class="inline-block px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-extrabold text-[11px] transition">
                                                Detail &amp; Ledger
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-12 text-center text-slate-400 font-semibold">
                                            Belum ada data member yang sesuai filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($members, 'links'))
                        <div class="p-4 border-t border-slate-100">
                            {{ $members->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Add Member Modal -->
        <div x-show="showAddModal"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-sm"
             style="display: none;"
             @keydown.escape.window="showAddModal = false">
            <div class="bg-white rounded-3xl p-6 w-full max-w-lg border border-slate-100 shadow-2xl space-y-4" @click.away="showAddModal = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-lg">Tambah Member Baru</h3>
                        <p class="text-xs text-slate-500">Pilih tier Retail (dapat poin) atau Reseller (harga reseller tanpa poin).</p>
                    </div>
                    <button type="button" @click="showAddModal = false" class="p-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500">Tutup</button>
                </div>

                <form method="POST" action="{{ route('admin.members.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" required class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nomor WhatsApp *</label>
                        <input type="text" name="phone" required placeholder="08xxxxxxxxxx" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tier Member *</label>
                            <select name="tier" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                                <option value="retail">Retail (Loyalty Poin)</option>
                                <option value="reseller">Reseller / Grosir (Non-Poin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Kode Referral (Opsional)</label>
                            <input type="text" name="referral_code" placeholder="Kode referral" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Catatan (Opsional)</label>
                        <textarea name="notes" rows="2" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold">Simpan Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
