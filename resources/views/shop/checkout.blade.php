@extends('layouts.shop')

@section('title', 'Form Pemesanan')
@section('meta_description', 'Isi data pengiriman, lalu konfirmasi pesanan dan cek ongkir langsung via WhatsApp admin Pusat Kurma Al Karim.')
@section('meta_robots', 'noindex, nofollow')

@push('styles')
<style>
    .co-wrap { max-width: 1080px; margin: 0 auto; padding: 24px 16px 56px; }
    .co-head h1 { font-family: var(--font-heading); font-size: clamp(24px, 3.4vw, 32px); color: var(--clr-primary-dark); }
    .co-head p { color: var(--clr-text-muted); font-size: 14px; margin: 6px 0 20px; }
    .co-steps { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; font-size: 13px; font-weight: 600; }
    .co-steps span { padding: 6px 12px; border-radius: 99px; background: #eef3ef; color: var(--clr-text-muted); }
    .co-steps span.on { background: var(--clr-primary); color: #fff; }
    .co-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 20px; align-items: start; }
    .co-card { background: #fff; border: 1px solid var(--clr-border); border-radius: 16px; padding: 20px; }
    .co-card + .co-card { margin-top: 16px; }
    .co-card h2 { font-size: 16px; font-weight: 700; color: var(--clr-primary-dark); margin-bottom: 14px; }
    .co-field { margin-bottom: 14px; }
    .co-field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--clr-text); }
    .co-field label small { font-weight: 400; color: var(--clr-text-muted); }
    .co-input, .co-textarea {
        width: 100%; min-height: 44px; padding: 10px 14px; font: inherit; font-size: 15px;
        border: 1.5px solid var(--clr-border); border-radius: 12px; background: #fff; color: var(--clr-text);
        transition: var(--transition);
    }
    .co-textarea { min-height: 84px; resize: vertical; }
    .co-input:focus, .co-textarea:focus { outline: none; border-color: var(--clr-primary-light); box-shadow: 0 0 0 3px rgba(5,150,105,.14); }
    .co-input.err, .co-textarea.err { border-color: var(--clr-danger); }
    .co-err { color: #b91c1c; font-size: 12.5px; margin-top: 5px; }
    .co-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .co-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .co-opt {
        display: flex; flex-direction: column; gap: 2px; text-align: left; padding: 12px 14px; min-height: 56px;
        border: 1.5px solid var(--clr-border); border-radius: 12px; background: #fff; color: var(--clr-text); transition: var(--transition);
    }
    .co-opt strong { font-size: 14px; }
    .co-opt span { font-size: 12px; color: var(--clr-text-muted); }
    .co-opt.on { border-color: var(--clr-primary); background: #ecfdf5; box-shadow: inset 0 0 0 1px var(--clr-primary); }
    .co-item { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #eef2ef; }
    .co-item:last-child { border-bottom: none; }
    .co-item-img { width: 54px; height: 54px; border-radius: 10px; object-fit: cover; background: var(--clr-surface-2); flex-shrink: 0; }
    .co-item-info { flex: 1; min-width: 0; }
    .co-item-name { font-size: 14px; font-weight: 600; line-height: 1.3; }
    .co-item-meta { font-size: 12.5px; color: var(--clr-text-muted); margin-top: 2px; font-variant-numeric: tabular-nums; }
    .co-item-sub { font-size: 14px; font-weight: 700; color: var(--clr-primary); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .co-total { display: flex; justify-content: space-between; align-items: baseline; padding-top: 14px; margin-top: 6px; border-top: 2px dashed var(--clr-border); }
    .co-total strong { font-size: 22px; color: var(--clr-primary); font-variant-numeric: tabular-nums; }
    .co-note { font-size: 12.5px; color: var(--clr-text-muted); margin-top: 6px; line-height: 1.5; }
    .co-submit {
        width: 100%; min-height: 50px; margin-top: 16px; border: none; border-radius: 14px; font-size: 15px; font-weight: 700;
        color: #fff; background: linear-gradient(135deg, #16a34a, #15803d); display: flex; align-items: center; justify-content: center; gap: 10px;
        box-shadow: 0 8px 20px rgba(21,128,61,.28); transition: var(--transition);
    }
    .co-submit:hover { filter: brightness(1.06); }
    .co-submit:disabled { background: #d1d5db; box-shadow: none; cursor: not-allowed; }
    .co-empty { text-align: center; padding: 48px 16px; background: #fff; border: 1px solid var(--clr-border); border-radius: 16px; }
    .co-empty i { font-size: 40px; color: var(--clr-primary); opacity: .4; margin-bottom: 12px; }
    .co-empty a { display: inline-block; margin-top: 14px; padding: 11px 22px; border-radius: 12px; background: var(--clr-primary); color: #fff; font-weight: 700; }
    .co-mobile-submit-wrap { display: none; }
    @media (max-width: 860px) {
        .co-grid { grid-template-columns: 1fr; }
        .co-summary { order: -1; }
        .co-summary .co-submit-desktop { display: none; }
        .co-mobile-submit-wrap { display: block; margin-top: 16px; }
    }
    @media (max-width: 480px) { .co-row { grid-template-columns: 1fr; } .co-card { padding: 16px; } }
</style>
@endpush

@section('content')
<script type="application/json" id="checkout-config">{!! json_encode(['whatsapp' => $whatsappNumber, 'branches' => $branches, 'freeGiftPromos' => $freeGiftPromos ?? []], JSON_UNESCAPED_UNICODE) !!}</script>

<div class="co-wrap" x-data="checkoutForm()">
    <div class="co-head">
        <h1>Form Pemesanan</h1>
        <p>Tanpa pembayaran online. Admin akan mengonfirmasi stok dan ongkir lewat WhatsApp.</p>
    </div>
    <div class="co-steps" aria-label="Alur pemesanan">
        <span>1. Pilih barang</span><span class="on">2. Isi form pengiriman</span><span>3. Konfirmasi via WhatsApp</span>
    </div>

    <template x-if="items.length === 0">
        <div class="co-empty">
            <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
            <h2>Keranjang masih kosong</h2>
            <p style="color:var(--clr-text-muted);font-size:14px;">Pilih produk di katalog terlebih dahulu.</p>
            <a href="{{ route('shop.index') }}">Kembali ke katalog</a>
        </div>
    </template>

    <form class="co-grid" x-show="items.length > 0" style="display:none;" @submit.prevent="submitWhatsApp" novalidate>
        <div>
            <div class="co-card">
                <h2>Cara penerimaan</h2>
                <div class="co-seg" role="group" aria-label="Cara penerimaan">
                    <button type="button" class="co-opt" :class="form.method === 'pickup' ? 'on' : ''" :aria-pressed="form.method === 'pickup'" @click="form.method = 'pickup'">
                        <strong>Ambil di toko</strong><span>Tanpa ongkir</span>
                    </button>
                    <button type="button" class="co-opt" :class="form.method === 'delivery' ? 'on' : ''" :aria-pressed="form.method === 'delivery'" @click="form.method = 'delivery'">
                        <strong>Kirim kurir</strong><span>Ongkir dicek admin</span>
                    </button>
                </div>

                <p class="co-note" x-show="form.method === 'delivery'" style="display:none;">Stok dari semua cabang digabung. Admin akan mengirim dari cabang yang stoknya tersedia.</p>

                <div class="co-field" style="margin-top:14px;" x-show="form.method === 'pickup'">
                    <label id="branch-label">Ambil di cabang mana?</label>
                    <div class="co-seg" role="group" aria-labelledby="branch-label">
                        <template x-for="b in branchList" :key="b.key">
                            <button type="button" class="co-opt" :class="form.branch === b.key ? 'on' : ''" :aria-pressed="form.branch === b.key" @click="form.branch = b.key">
                                <strong x-text="b.label"></strong><span x-text="b.subtitle"></span>
                            </button>
                        </template>
                    </div>
                    <div class="co-err" x-show="errors.branch" x-text="errors.branch"></div>
                </div>
            </div>

            <div class="co-card">
                <h2>Data penerima</h2>
                <div class="co-field">
                    <label for="co-name">Nama lengkap</label>
                    <input id="co-name" class="co-input" :class="errors.name ? 'err' : ''" type="text" autocomplete="name" x-model="form.name" placeholder="Nama penerima">
                    <div class="co-err" x-show="errors.name" x-text="errors.name"></div>
                </div>
                <div class="co-field">
                    <label for="co-phone">Nomor WhatsApp</label>
                    <input id="co-phone" class="co-input" :class="errors.phone ? 'err' : ''" type="tel" inputmode="tel" autocomplete="tel" x-model="form.phone" placeholder="08xxxxxxxxxx">
                    <div class="co-err" x-show="errors.phone" x-text="errors.phone"></div>
                </div>

                <div x-show="form.method === 'delivery'" style="display:none;">
                    <div class="co-field">
                        <label for="co-address">Alamat lengkap <small>(jalan, RT/RW, patokan)</small></label>
                        <textarea id="co-address" class="co-textarea" :class="errors.address ? 'err' : ''" autocomplete="street-address" x-model="form.address" placeholder="Contoh: Jl. Raya Cianjur No. 12, RT 02/RW 03, dekat masjid"></textarea>
                        <div class="co-err" x-show="errors.address" x-text="errors.address"></div>
                    </div>
                    <div class="co-row">
                        <div class="co-field">
                            <label for="co-district">Kecamatan</label>
                            <input id="co-district" class="co-input" :class="errors.district ? 'err' : ''" type="text" x-model="form.district" placeholder="Kecamatan">
                            <div class="co-err" x-show="errors.district" x-text="errors.district"></div>
                        </div>
                        <div class="co-field">
                            <label for="co-city">Kota / Kabupaten</label>
                            <input id="co-city" class="co-input" :class="errors.city ? 'err' : ''" type="text" x-model="form.city" placeholder="Kota/Kabupaten">
                            <div class="co-err" x-show="errors.city" x-text="errors.city"></div>
                        </div>
                    </div>
                </div>

                <div class="co-field" style="margin-bottom:0;">
                    <label for="co-notes">Catatan tambahan <small>(opsional)</small></label>
                    <textarea id="co-notes" class="co-textarea" x-model="form.notes" placeholder="Contoh: kirim sore hari, bungkus rapi untuk hadiah"></textarea>
                </div>
            </div>

            <div class="co-mobile-submit-wrap">
                <button type="submit" class="co-submit" id="btn-confirm-whatsapp-mobile">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true" style="font-size:20px;"></i>
                    Konfirmasi &amp; Cek Ongkir via WhatsApp
                </button>
                <p class="co-note" style="text-align:center;">Anda akan diarahkan ke WhatsApp admin dengan rincian pesanan lengkap.</p>
            </div>
        </div>

        <aside class="co-summary">
            <div class="co-card">
                <h2>Ringkasan pesanan</h2>
                <template x-for="item in items" :key="item.id">
                    <div class="co-item">
                        <template x-if="item.image_path">
                            <img class="co-item-img" :src="'/storage/' + item.image_path" :alt="item.name" onerror="this.style.display='none'">
                        </template>
                        <div class="co-item-info">
                            <div class="co-item-name" x-text="item.name"></div>
                            <div class="co-item-meta" x-text="qtyLabel(item) + ' × Rp ' + formatNumber(getItemPrice(item)) + '/' + item.price_unit"></div>
                        </div>
                        <div class="co-item-sub" x-text="'Rp ' + formatNumber(getItemPrice(item) * item.qty)"></div>
                    </div>
                </template>
                <div class="co-total">
                    <span>Total barang</span>
                    <strong x-text="'Rp ' + formatNumber(finalSubtotal)"></strong>
                </div>

                {{-- Progress menuju Hadiah Produk Gratis --}}
                <template x-if="upcomingFreeGiftPromo && eligibleFreeGiftPromos.length === 0">
                    <div style="margin-top:12px;padding:10px 12px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;font-size:12.5px;color:#78350f;">
                        <div style="display:flex;justify-content:space-between;font-weight:700;">
                            <span x-text="'Tambah belanja Rp ' + formatNumber(upcomingFreeGiftPromo.remainingAmount) + ' lagi!'"></span>
                            <span x-text="upcomingFreeGiftPromo.progressPct + '%'"></span>
                        </div>
                        <div style="font-size:12px;margin-top:2px;"
                             x-text="'Dapatkan Gratis ' + upcomingFreeGiftPromo.promo.gift_qty + ' ' + ((upcomingFreeGiftPromo.promo.gift_products[0] && upcomingFreeGiftPromo.promo.gift_products[0].name) || 'produk') + ' (' + upcomingFreeGiftPromo.promo.name + ')'"></div>
                        <div style="width:100%;height:6px;background:#fde68a;border-radius:99px;overflow:hidden;margin-top:6px;">
                            <div style="height:100%;background:#d97706;border-radius:99px;" :style="'width:' + upcomingFreeGiftPromo.progressPct + '%'"></div>
                        </div>
                    </div>
                </template>

                {{-- Banner Hadiah Produk Gratis Aktif --}}
                <template x-for="gp in eligibleFreeGiftPromos" :key="'co-gift-' + gp.id">
                    <div style="margin-top:12px;padding:12px 14px;border-radius:14px;background:#ecfdf5;border:1.5px solid #34d399;color:#065f46;">
                        <span style="display:inline-block;padding:2px 8px;border-radius:99px;background:#065f46;color:#fff;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;">
                            Hadiah Gratis Promo
                        </span>
                        <div style="font-size:13.5px;font-weight:800;color:#022c22;margin-top:4px;" x-text="gp.name"></div>
                        <div style="font-size:12px;margin-top:2px;"
                             x-text="'Selamat! Anda berhak mendapat Gratis ' + gp.maxQty + ' produk (Rp 0) otomatis masuk pesanan:'"></div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;">
                            <template x-for="gprod in gp.gift_products" :key="'co-gopt-' + gp.id + '-' + gprod.id">
                                <button type="button"
                                        @click="selectFreeGift(gp.id, gprod.id)"
                                        :style="Number(selectedGifts[gp.id]) === Number(gprod.id) ? 'background:#047857;color:#fff;border-color:#047857;' : 'background:#fff;color:#065f46;border-color:#6ee7b7;'"
                                        style="padding:6px 11px;border-radius:10px;border:1.5px solid;font-size:12px;font-weight:700;cursor:pointer;">
                                    <span x-text="(Number(selectedGifts[gp.id]) === Number(gprod.id) ? '✓ ' : '') + gprod.name + ' (' + gp.maxQty + ' ' + gprod.price_unit + ')'"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Kupon Promo --}}
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid #eef2ef;">
                    <label for="co-coupon" style="display:block;font-size:12px;font-weight:700;color:var(--clr-text-muted);margin-bottom:6px;">Kode Kupon Promo (Opsional)</label>
                    <div style="display:flex;gap:8px;">
                        <input id="co-coupon" type="text" x-model="couponInput" @keydown.enter.prevent="applyCoupon()"
                               placeholder="Contoh: BERKAH10"
                               style="flex:1;min-width:0;min-height:38px;padding:6px 10px;border:1.5px solid var(--clr-border);border-radius:10px;font-size:13px;font-weight:700;text-transform:uppercase;">
                        <button type="button" x-show="!appliedCoupon" @click="applyCoupon()" :disabled="couponLoading"
                                style="padding:0 14px;min-height:38px;border:none;border-radius:10px;background:var(--clr-primary);color:#fff;font-size:12.5px;font-weight:700;">
                            Pakai
                        </button>
                        <button type="button" x-show="appliedCoupon" @click="removeCoupon()"
                                style="padding:0 14px;min-height:38px;border:1px solid #fecdd3;border-radius:10px;background:#fff1f2;color:#be123c;font-size:12.5px;font-weight:700;">
                            Hapus
                        </button>
                    </div>
                    <div x-show="promoDiscountTotal > 0" style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:700;color:#b45309;margin-top:8px;">
                        <span>Potongan Promo Otomatis</span>
                        <span x-text="'- Rp ' + formatNumber(promoDiscountTotal)"></span>
                    </div>
                    <div x-show="couponDiscount > 0" style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:700;color:#059669;margin-top:6px;">
                        <span x-text="'Kupon ' + (appliedCoupon ? appliedCoupon.code : '')"></span>
                        <span x-text="'- Rp ' + formatNumber(couponDiscount)"></span>
                    </div>
                    <div x-show="couponMessage && couponDiscount === 0" x-text="couponMessage" style="font-size:12px;color:#be123c;margin-top:6px;"></div>
                </div>
                <p class="co-note">Belum termasuk ongkir. Admin akan menghitung ongkir dan memastikan ketersediaan stok.</p>

                <div class="co-submit-desktop">
                    <button type="submit" class="co-submit" id="btn-confirm-whatsapp">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true" style="font-size:20px;"></i>
                        Konfirmasi &amp; Cek Ongkir via WhatsApp
                    </button>
                    <p class="co-note" style="text-align:center;">Anda akan diarahkan ke WhatsApp admin dengan rincian pesanan lengkap.</p>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutForm', () => {
        let cfg = { whatsapp: '6281234567890', branches: {} };
        try { cfg = JSON.parse(document.getElementById('checkout-config').textContent); } catch (e) {}
        const saved = (() => { try { return JSON.parse(localStorage.getItem('pk_checkout_form') || '{}'); } catch (e) { return {}; } })();
        const branchList = Object.values(cfg.branches || {});

        return {
            branchList,
            freeGiftPromos: Array.isArray(cfg.freeGiftPromos) ? cfg.freeGiftPromos : [],
            selectedGifts: {},
            errors: {},
            isSubmitting: false,
            couponInput: '',
            couponLoading: false,
            appliedCoupon: null,
            couponMessage: '',
            get items() { return window.__cartStore ? window.__cartStore.items : []; },
            get subtotal() { return window.__cartStore ? window.__cartStore.subtotal : 0; },
            get promoDiscountTotal() { return window.__cartStore ? window.__cartStore.promoDiscountTotal : 0; },
            get eligibleFreeGiftPromos() {
                return (this.freeGiftPromos || []).map(promo => {
                    const minPurchase = parseInt(promo.min_purchase || 0, 10);
                    if (this.subtotal < minPurchase) return null;
                    const baseQty = Math.max(1, parseInt(promo.gift_qty || 1, 10));
                    const maxQty = (promo.allow_multiple && minPurchase > 0)
                        ? Math.floor(this.subtotal / minPurchase) * baseQty
                        : baseQty;
                    return { ...promo, maxQty };
                }).filter(Boolean);
            },
            get upcomingFreeGiftPromo() {
                if (this.subtotal <= 0) return null;
                const next = (this.freeGiftPromos || []).find(p => parseInt(p.min_purchase || 0, 10) > this.subtotal);
                if (!next) return null;
                const target = Math.max(1, parseInt(next.min_purchase || 0, 10));
                return {
                    promo: next,
                    remainingAmount: Math.max(0, target - this.subtotal),
                    progressPct: Math.min(100, Math.round((this.subtotal / target) * 100)),
                };
            },
            selectFreeGift(promoId, productId) {
                this.selectedGifts[promoId] = Number(productId);
            },
            get claimedGiftPayload() {
                return this.eligibleFreeGiftPromos.map(gp => {
                    const chosenId = Number(this.selectedGifts[gp.id] || (gp.gift_products[0] ? gp.gift_products[0].id : 0));
                    const prod = (gp.gift_products || []).find(p => Number(p.id) === chosenId) || (gp.gift_products || [])[0];
                    if (!prod) return null;
                    return {
                        id: Number(prod.id),
                        name: prod.name,
                        price_unit: prod.price_unit || 'pcs',
                        qty: gp.maxQty,
                        gift_promo_id: Number(gp.id),
                        promo_name: gp.name,
                    };
                }).filter(Boolean);
            },
            get couponDiscount() {
                if (!this.appliedCoupon) return 0;
                const base = Math.max(0, this.subtotal - this.promoDiscountTotal);
                if (base < (this.appliedCoupon.min_purchase || 0)) return 0;
                if (this.appliedCoupon.discount_type === 'percent') {
                    let d = Math.round(base * (this.appliedCoupon.discount_value || 0) / 100);
                    if (this.appliedCoupon.max_discount) d = Math.min(d, this.appliedCoupon.max_discount);
                    return Math.min(d, base);
                }
                return Math.min(this.appliedCoupon.discount_value || 0, base);
            },
            get finalSubtotal() {
                return Math.max(0, this.subtotal - this.promoDiscountTotal - this.couponDiscount);
            },
            getItemPrice(item) { return window.__cartStore.getItemPrice(item); },
            formatNumber(n) { return new Intl.NumberFormat('id-ID').format(n); },
            form: {
                method: saved.method === 'pickup' ? 'pickup' : 'delivery',
                branch: saved.branch || '',
                name: saved.name || '',
                phone: saved.phone || '',
                address: saved.address || '',
                district: saved.district || '',
                city: saved.city || '',
                notes: '',
            },

            init() {
                (this.freeGiftPromos || []).forEach(p => {
                    if (p.gift_products && p.gift_products[0]) {
                        this.selectedGifts[p.id] = Number(p.gift_products[0].id);
                    }
                });
                this.$watch('form', v => {
                    const { notes, ...rest } = v;
                    localStorage.setItem('pk_checkout_form', JSON.stringify(rest));
                });
            },

            qtyLabel(item) {
                if (item.price_unit === 'gram') {
                    return item.qty >= 1000 ? (item.qty / 1000) + ' kg' : item.qty + ' g';
                }
                return item.qty + ' ' + item.price_unit;
            },

            branchLabel() {
                const b = cfg.branches[this.form.branch];
                return b ? b.label : '';
            },

            validate() {
                const e = {};
                const f = this.form;
                if (f.name.trim().length < 3) e.name = 'Nama lengkap minimal 3 karakter.';
                const digits = f.phone.replace(/\D/g, '');
                if (digits.length < 9 || digits.length > 15) e.phone = 'Nomor WhatsApp tidak valid (9-15 digit).';
                if (f.method === 'pickup' && !cfg.branches[f.branch]) e.branch = 'Pilih cabang tempat Anda mengambil pesanan.';
                if (f.method === 'delivery') {
                    if (f.address.trim().length < 10) e.address = 'Alamat lengkap minimal 10 karakter.';
                    if (!f.district.trim()) e.district = 'Kecamatan wajib diisi.';
                    if (!f.city.trim()) e.city = 'Kota/Kabupaten wajib diisi.';
                }
                this.errors = e;
                return Object.keys(e).length === 0;
            },

            async applyCoupon() {
                const code = (this.couponInput || '').trim().toUpperCase();
                if (!code || this.couponLoading) return;
                this.couponLoading = true;
                this.couponMessage = '';
                try {
                    const res = await fetch('{{ route("shop.promo.validate") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ code, subtotal: Math.max(0, this.subtotal - this.promoDiscountTotal) })
                    });
                    const data = await res.json();
                    if (res.ok && data.valid) {
                        this.appliedCoupon = data;
                        this.couponMessage = data.message || 'Kupon diterapkan.';
                    } else {
                        this.appliedCoupon = null;
                        this.couponMessage = data.message || 'Kode promo tidak valid.';
                    }
                } catch (e) {
                    this.couponMessage = 'Gagal memeriksa kode kupon.';
                } finally {
                    this.couponLoading = false;
                }
            },

            removeCoupon() {
                this.appliedCoupon = null;
                this.couponInput = '';
                this.couponMessage = '';
            },

            buildMessage(orderCode = null) {
                const f = this.form;
                const lines = ['Halo Admin Pusat Kurma, saya ingin memesan:'];
                if (orderCode) lines.push(`*Kode Pesanan: ${orderCode}*`);
                lines.push('', '*DAFTAR BARANG*');
                this.items.forEach((item, i) => {
                    const price = this.getItemPrice(item);
                    lines.push(`${i + 1}. ${item.name}`);
                    lines.push(`   ${this.qtyLabel(item)} x Rp ${this.formatNumber(price)}/${item.price_unit} = Rp ${this.formatNumber(price * item.qty)}`);
                });
                const gifts = this.claimedGiftPayload;
                if (gifts.length > 0) {
                    lines.push('', '*HADIAH GRATIS PROMO*');
                    gifts.forEach((g) => {
                        lines.push(`- ${g.name} (${g.qty} ${g.price_unit}) — *GRATIS (Rp 0)* [${g.promo_name}]`);
                    });
                }
                if (this.promoDiscountTotal > 0) {
                    lines.push('', `Potongan Promo: -Rp ${this.formatNumber(this.promoDiscountTotal)}`);
                }
                if (this.couponDiscount > 0 && this.appliedCoupon) {
                    lines.push(`Kupon (${this.appliedCoupon.code}): -Rp ${this.formatNumber(this.couponDiscount)}`);
                }
                lines.push('', `*Total barang: Rp ${this.formatNumber(this.finalSubtotal)}* (belum termasuk ongkir)`, '');
                lines.push('*DATA PENERIMA*');
                lines.push(`Nama: ${f.name.trim()}`);
                lines.push(`WhatsApp: ${f.phone.trim()}`);
                lines.push(`Penerimaan: ${f.method === 'pickup' ? 'Ambil di toko' : 'Kirim kurir'}`);
                if (f.method === 'pickup') {
                    lines.push(`Cabang pengambilan: ${this.branchLabel()}`);
                } else {
                    lines.push('Cabang pengirim: sesuai stok tersedia (semua cabang)');
                }
                if (f.method === 'delivery') {
                    lines.push(`Alamat: ${f.address.trim()}`);
                    lines.push(`Kecamatan: ${f.district.trim()}`);
                    lines.push(`Kota/Kab: ${f.city.trim()}`);
                }
                if (f.notes.trim()) lines.push(`Catatan: ${f.notes.trim()}`);
                lines.push('', f.method === 'delivery'
                    ? 'Mohon konfirmasi ketersediaan barang dan cek ongkir ke alamat di atas. Terima kasih.'
                    : `Mohon konfirmasi ketersediaan barang di cabang ${this.branchLabel()}. Terima kasih.`);
                return lines.join('\n');
            },

            async submitWhatsApp() {
                if (this.isSubmitting || this.items.length === 0 || !this.validate()) {
                    this.$nextTick(() => document.querySelector('.co-input.err, .co-textarea.err')?.focus());
                    return;
                }
                this.isSubmitting = true;
                let orderCode = null;

                try {
                    const controller = new AbortController();
                    const timer = setTimeout(() => controller.abort(), 5000);
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch('{{ route("shop.checkout.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            ...this.form,
                            promo_code: this.appliedCoupon ? this.appliedCoupon.code : null,
                            items: this.items.map(i => ({ id: i.id, qty: i.qty })),
                            gift_items: this.claimedGiftPayload.map(g => ({ id: g.id, qty: g.qty, gift_promo_id: g.gift_promo_id })),
                        }),
                        signal: controller.signal,
                    });
                    clearTimeout(timer);
                    if (res.ok) {
                        const data = await res.json();
                        if (data.success && data.order_code) orderCode = data.order_code;
                    }
                } catch (e) {
                    // Tetap lanjutkan ke WhatsApp meskipun simpan DB timeout/gagal
                } finally {
                    this.isSubmitting = false;
                }

                const waMessage = this.buildMessage(orderCode);
                if (window.__cartStore && typeof window.__cartStore.clearCart === 'function') {
                    window.__cartStore.clearCart();
                }
                localStorage.removeItem('pk_cart');
                localStorage.removeItem('pk_cart_saved_at');

                const url = `https://wa.me/${cfg.whatsapp}?text=${encodeURIComponent(waMessage)}`;
                window.location.href = url;
            },
        };
    });
});
</script>
@endpush
