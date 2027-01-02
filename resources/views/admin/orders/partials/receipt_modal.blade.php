{{-- Modal Custom Cetak Resi / Nota PDF (A4) untuk Pesanan Online & Mode Reseller / Dropship --}}
<div x-show="showReceiptModal" x-cloak
     @keydown.escape.window="showReceiptModal = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     style="display:none;">
    <div class="absolute inset-0 bg-black/45 backdrop-blur-sm" @click="showReceiptModal = false"></div>
    <div class="relative bg-white dark:bg-dp-800 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-100 dark:border-dp-700">
        {{-- Header --}}
        <div class="px-5 py-4 border-b border-slate-100 dark:border-dp-700 flex items-start justify-between gap-3">
            <div>
                <h3 class="font-extrabold text-slate-800 dark:text-purple-100 text-base leading-tight">
                    Cetak Resi / Packing List
                </h3>
                <p class="text-xs font-mono font-bold text-emerald-700 dark:text-emerald-400 mt-0.5" x-text="receiptOrderCode"></p>
            </div>
            <button type="button" @click="showReceiptModal = false"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-dp-700 transition"
                    aria-label="Tutup modal cetak resi">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-5 flex flex-col gap-4 max-h-[75vh] overflow-y-auto">
            {{-- Preset Cepat --}}
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-purple-300 mb-2">Preset Cepat:</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="applyReceiptPreset('standard')"
                            :class="(receiptOpts.show_shop_name && receiptOpts.show_shop_address && receiptOpts.show_shop_phone && receiptOpts.show_prices)
                                ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm'
                                : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 dark:bg-dp-700 dark:text-purple-100 dark:border-dp-600'"
                            class="px-3 py-2 rounded-xl border text-xs font-bold transition">
                        Standar Toko
                    </button>
                    <button type="button" @click="applyReceiptPreset('reseller')"
                            :class="(!receiptOpts.show_shop_name && !receiptOpts.show_shop_address && !receiptOpts.show_shop_phone && !receiptOpts.show_prices)
                                ? 'bg-amber-600 text-white border-amber-600 shadow-sm'
                                : 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100 dark:bg-dp-700 dark:text-amber-300 dark:border-dp-600'"
                            class="px-3 py-2 rounded-xl border text-xs font-bold transition">
                        Mode Reseller / Dropship
                    </button>
                </div>
            </div>

            {{-- Pilihan Mode Layout Cetak --}}
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-purple-300 mb-2">Mode Layout Cetak:</p>
                <div class="grid grid-cols-3 gap-1.5">
                    <button type="button" @click="receiptLayout = 'a4-horizontal'"
                            :class="receiptLayout === 'a4-horizontal'
                                ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm'
                                : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 dark:bg-dp-700 dark:text-purple-100 dark:border-dp-600'"
                            class="px-2 py-2 rounded-xl border text-[11px] font-bold leading-tight text-center transition">
                        A4 Horizontal<br><span class="font-normal opacity-85">Kiri–Kanan</span>
                    </button>
                    <button type="button" @click="receiptLayout = 'a4-vertical'"
                            :class="receiptLayout === 'a4-vertical'
                                ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm'
                                : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 dark:bg-dp-700 dark:text-purple-100 dark:border-dp-600'"
                            class="px-2 py-2 rounded-xl border text-[11px] font-bold leading-tight text-center transition">
                        A4 Vertikal<br><span class="font-normal opacity-85">Atas–Bawah</span>
                    </button>
                    <button type="button" @click="receiptLayout = 'thermal-a6'"
                            :class="receiptLayout === 'thermal-a6'
                                ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm'
                                : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 dark:bg-dp-700 dark:text-purple-100 dark:border-dp-600'"
                            class="px-2 py-2 rounded-xl border text-[11px] font-bold leading-tight text-center transition">
                        Thermal A6<br><span class="font-normal opacity-85">2 Lembar</span>
                    </button>
                </div>
            </div>

            {{-- Opsi Elemen yang Ditampilkan --}}
            <div class="bg-slate-50 dark:bg-dp-700/60 border border-slate-200 dark:border-dp-600 rounded-xl p-3.5 flex flex-col gap-2.5">
                <p class="text-xs font-bold text-slate-600 dark:text-purple-200">Pilih informasi yang ditampilkan:</p>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_shop_name"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan Nama Toko</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_shop_address"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan Alamat Toko</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_shop_phone"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan No. Telepon / Kontak Toko</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_prices"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan Harga Produk &amp; Total</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_product_names"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan Nama Produk / Daftar Barang</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_customer_phone"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan No. HP Penerima</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-700 dark:text-purple-100 cursor-pointer select-none">
                    <input type="checkbox" x-model="receiptOpts.show_customer_address"
                           class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Tampilkan Alamat Penerima</span>
                </label>
            </div>

            {{-- Identitas Pengirim Pengganti (Opsional untuk Reseller / Dropship) --}}
            <div class="border border-dashed border-slate-300 dark:border-dp-600 rounded-xl p-3.5 flex flex-col gap-3">
                <div>
                    <p class="text-xs font-bold text-slate-600 dark:text-purple-200">Pengirim Reseller / Dropship (Opsional)</p>
                    <p class="text-xs text-slate-400 mt-0.5">Isi jika ingin mencantumkan nama &amp; nomor reseller sebagai pengirim.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-purple-300 mb-1">Nama Pengirim / Reseller</label>
                    <input type="text" x-model="receiptOpts.sender_name" maxlength="120"
                           placeholder="Contoh: Toko Barokah"
                           class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 bg-white dark:bg-dp-700 dark:border-dp-600 dark:text-purple-100">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-purple-300 mb-1">No. HP Pengirim</label>
                    <input type="text" x-model="receiptOpts.sender_phone" maxlength="40"
                           placeholder="Contoh: 0812xxxxxxxx"
                           class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 bg-white dark:bg-dp-700 dark:border-dp-600 dark:text-purple-100">
                </div>
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="px-5 py-4 border-t border-slate-100 dark:border-dp-700 flex flex-wrap items-center gap-2 bg-slate-50/70 dark:bg-dp-800">
            <button type="button" @click="showReceiptModal = false"
                    class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                Batal
            </button>
            <button type="button" @click="printCustomReceipt()"
                    class="px-3.5 py-2.5 bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-600 text-xs font-bold rounded-xl transition inline-flex items-center justify-center gap-1.5">
                PDF (A4)
            </button>
            <button type="button" @click="openInteractivePrint()"
                    class="flex-1 py-2.5 px-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition inline-flex items-center justify-center gap-1.5 shadow-sm whitespace-nowrap">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                <span>Cetak &amp; Gabung Everpro</span>
            </button>
        </div>
    </div>
</div>
