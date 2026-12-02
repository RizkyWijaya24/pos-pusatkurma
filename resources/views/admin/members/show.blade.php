<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.members.index') }}" class="text-xs font-extrabold text-emerald-700 hover:underline">&larr; Daftar Member</a>
                    <span class="text-slate-300">/</span>
                    <span class="font-mono text-xs font-bold text-slate-500">{{ $member->member_code }}</span>
                </div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight mt-1">{{ $member->name }}</h2>
            </div>
            <div class="flex items-center gap-2">
                @if($member->tier === 'reseller')
                    <span class="px-3 py-1.5 rounded-xl bg-amber-100 text-amber-900 font-black text-xs uppercase">Tier Reseller / Grosir</span>
                @else
                    <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-900 font-black text-xs uppercase">Tier Retail Loyalty</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile & Edit Form -->
                <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="font-extrabold text-slate-800 text-base">Profil &amp; Pengaturan Akun</h3>
                        <span class="text-xs font-mono font-bold text-slate-500">Kode Ref: {{ $member->referral_code ?? '-' }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.members.update', $member) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Member *</label>
                                <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nomor WhatsApp (628...) *</label>
                                <input type="text" name="phone" value="{{ old('phone', $member->phone_normalized) }}" required class="w-full py-2 px-3 text-sm font-mono font-semibold border border-slate-200 rounded-xl">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tier Member</label>
                                <select name="tier" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                                    <option value="retail" {{ $member->tier === 'retail' ? 'selected' : '' }}>Retail (Dapat &amp; Tukar Poin)</option>
                                    <option value="reseller" {{ $member->tier === 'reseller' ? 'selected' : '' }}>Reseller / Grosir (Harga Reseller, Non-Poin)</option>
                                </select>
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" {{ $member->is_active ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-500 h-4 w-4">
                                    <span class="text-xs font-bold text-slate-700">Member Aktif di Semua Cabang</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Catatan Internal</label>
                            <textarea name="notes" rows="2" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">{{ old('notes', $member->notes) }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                            <span>Cabang daftar: <strong class="text-slate-600">{{ $member->registered_branch ?? '-' }}</strong> &bull; Referrer: <strong class="text-slate-600">{{ $member->referrer?->name ?? '-' }}</strong></span>
                            <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-extrabold transition">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Balance Summary + Manual Point Adjustment + Merge -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Saldo Poin Saat Ini</span>
                            <div class="text-3xl font-black text-emerald-700 mt-1">{{ number_format($member->points_balance, 0, ',', '.') }} <span class="text-sm font-bold text-slate-500">poin</span></div>
                            <p class="text-xs text-slate-500 mt-1">Akumulasi seumur hidup: <strong>{{ number_format($member->lifetime_points_earned, 0, ',', '.') }}</strong> poin</p>
                        </div>

                        <form method="POST" action="{{ route('admin.members.adjust-points', $member) }}" class="pt-4 border-t border-slate-100 space-y-3">
                            @csrf
                            <h4 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider">Koreksi Saldo Poin Manual</h4>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 mb-1">Selisih Poin (+ tambah / - kurang)</label>
                                <input type="number" name="delta_points" required placeholder="Contoh: 5000 atau -2500" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 mb-1">Alasan Koreksi *</label>
                                <input type="text" name="reason" required placeholder="Misal: Kompensasi kendala transaksi" class="w-full py-2 px-3 text-sm font-semibold border border-slate-200 rounded-xl">
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-extrabold transition">
                                Catat Mutasi Koreksi
                            </button>
                        </form>
                    </div>

                    @if($mergeCandidates->count() > 0)
                        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3">
                            <h4 class="font-extrabold text-rose-800 text-xs uppercase tracking-wider">Gabungkan Akun Duplikat</h4>
                            <p class="text-[11px] text-slate-500">Pindahkan seluruh poin, riwayat transaksi, dan ledger akun ini ke akun utama tujuan jika nomor ganda.</p>
                            <form method="POST" action="{{ route('admin.members.merge') }}" onsubmit="return confirm('Yakin menggabungkan seluruh poin dan transaksi member ini ke akun tujuan? Akun asal akan dinonaktifkan.')">
                                @csrf
                                <input type="hidden" name="source_member_id" value="{{ $member->id }}">
                                <div class="space-y-2">
                                    <select name="target_member_id" required class="w-full py-2 px-3 text-xs font-semibold border border-slate-200 rounded-xl">
                                        <option value="">-- Pilih Akun Tujuan --</option>
                                        @foreach($mergeCandidates as $candidate)
                                            <option value="{{ $candidate->id }}">{{ $candidate->name }} ({{ $candidate->phone_normalized }} &bull; {{ number_format($candidate->points_balance) }} poin)</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-extrabold transition">
                                        Gabung ke Akun Terpilih
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Point Ledger Audit Table -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-base">Audit Trail Mutasi Poin (Ledger)</h3>
                        <p class="text-xs text-slate-400">Setiap perolehan, penukaran, kedaluwarsa, reversal, dan koreksi tercatat permanen.</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-black text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Jenis Mutasi</th>
                                <th class="py-3 px-4">Transaksi / Keterangan</th>
                                <th class="py-3 px-4 text-right">Mutasi Poin</th>
                                <th class="py-3 px-4 text-right">Saldo Akhir</th>
                                <th class="py-3 px-4">Kedaluwarsa</th>
                                <th class="py-3 px-4">Cabang / Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                            @forelse($ledgers as $row)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $row->created_at?->format('d M Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase {{ $row->points >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $row->type }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div>{{ $row->description ?? '-' }}</div>
                                        @if($row->transaction)
                                            <div class="text-[11px] font-mono text-emerald-700">#{{ $row->transaction->transaction_code }} (Rp {{ number_format($row->transaction->total_price, 0, ',', '.') }})</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-black {{ $row->points >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $row->points >= 0 ? '+' : '' }}{{ number_format($row->points, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-extrabold text-slate-900">{{ number_format($row->balance_after, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                        @if($row->expires_at)
                                            {{ $row->expires_at->format('d M Y') }}
                                            <span class="text-[10px] text-slate-400">(Sisa batch: {{ number_format($row->remaining_points ?? 0, 0, ',', '.') }})</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-slate-500">{{ $row->branch ?? '-' }} &bull; {{ $row->creator?->name ?? 'Sistem' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400">Belum ada riwayat mutasi poin untuk member ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($ledgers, 'links'))
                    <div class="p-4 border-t border-slate-100">
                        {{ $ledgers->links() }}
                    </div>
                @endif
            </div>

            <!-- Referrals & Recent Transactions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 space-y-3">
                    <h3 class="font-extrabold text-slate-800 text-sm">Member yang Direkomendasikan ({{ $referrals->count() }})</h3>
                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse($referrals as $ref)
                            <div class="py-2.5 flex items-center justify-between">
                                <div>
                                    <a href="{{ route('admin.members.show', $ref) }}" class="font-extrabold text-emerald-700 hover:underline">{{ $ref->name }}</a>
                                    <div class="font-mono text-[11px] text-slate-400">{{ $ref->phone_normalized }} &bull; {{ $ref->member_code }}</div>
                                </div>
                                <span class="text-[11px] font-bold text-slate-600">{{ $ref->created_at?->format('d M Y') }}</span>
                            </div>
                        @empty
                            <p class="text-slate-400 py-4">Belum ada member yang mendaftar melalui kode referral member ini.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 space-y-3">
                    <h3 class="font-extrabold text-slate-800 text-sm">20 Transaksi Terbaru</h3>
                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse($transactions as $trx)
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-mono font-extrabold text-slate-800">{{ $trx->transaction_code }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $trx->created_at?->format('d M Y H:i') }} &bull; {{ $trx->branch }} &bull; {{ $trx->payment_method }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-extrabold text-slate-900">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                                    <div class="text-[11px] font-bold text-emerald-700">
                                        @if($trx->points_earned > 0)+{{ number_format($trx->points_earned) }} poin @endif
                                        @if($trx->points_redeemed > 0) <span class="text-rose-600">-{{ number_format($trx->points_redeemed) }} tukar</span> @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-400 py-4">Belum ada transaksi terhubung.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
