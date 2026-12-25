@php
    $isAlpine = $alpineMode ?? false;
    $idPrefix = $cardIdPrefix ?? '';
@endphp

@if($isAlpine)
    <article class="catalog-card"
             :class="{ 'catalog-card--featured': product.is_featured, 'catalog-card--empty': getBranchStatus(product.branch_status) === 'empty' }"
             :id="'{{ $idPrefix }}product-card-' + product.id"
             x-data="{ selectedGrams: 500 }">

        {{-- Media Thumbnail --}}
        <div class="catalog-card-media">
            <a :href="product.detail_url" class="catalog-card-img-link" :aria-label="'Lihat detail ' + product.name">
                <template x-if="product.image_url">
                    <img :src="product.image_url"
                         :alt="product.name"
                         class="catalog-card-img"
                         loading="lazy"
                         x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex';">
                </template>
                <div class="catalog-card-placeholder" :style="product.image_url ? 'display:none;' : 'display:flex;'">
                    <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    <span>Pusat Kurma</span>
                </div>
            </a>

            {{-- Top Left Status Badges --}}
            <div class="catalog-card-top-badges">
                <span class="catalog-pill-badge catalog-pill-badge--promo" x-show="product.promo" x-text="product.promo ? product.promo.badge : ''"></span>
                <span class="catalog-pill-badge catalog-pill-badge--featured" x-show="product.is_featured">
                    Unggulan
                </span>
                <span class="catalog-pill-badge catalog-pill-badge--shipping" x-show="product.is_free_shipping">
                    Gratis Ongkir
                </span>
            </div>

            {{-- Top Right Wishlist & Compare Actions --}}
            <div class="catalog-card-quick-actions">
                <button type="button"
                        class="catalog-icon-btn"
                        :data-wishlist-id="product.id"
                        :id="'{{ $idPrefix }}wishlist-btn-' + product.id"
                        @click.stop="handleWishlist(product)"
                        title="Simpan ke Wishlist"
                        :aria-label="'Simpan ' + product.name + ' ke wishlist'">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                </button>
                <button type="button"
                        class="catalog-icon-btn"
                        :data-compare-id="product.id"
                        :id="'{{ $idPrefix }}compare-btn-' + product.id"
                        @click.stop="handleCompare(product)"
                        title="Bandingkan Produk"
                        :aria-label="'Bandingkan ' + product.name">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Bottom Left Real-time Branch Availability Badge (Safe: No Stock Count) --}}
            <div class="catalog-stock-badge"
                 :class="'catalog-stock-badge--' + getBranchStatus(product.branch_status)">
                <span class="catalog-stock-dot" aria-hidden="true"></span>
                <span x-text="getStockStatusLabel(product.branch_status)"></span>
            </div>
        </div>

        {{-- Card Content --}}
        <div class="catalog-card-body">
            <div class="catalog-card-category" x-show="product.category" x-text="product.category"></div>

            <h3 class="catalog-card-title">
                <a :href="product.detail_url" x-text="product.name"></a>
            </h3>

            {{-- Price Block: Gram Mode vs Regular Unit --}}
            <template x-if="product.price_unit === 'gram'">
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main" x-text="'Rp ' + formatPrice(getGramTotalPrice(product, selectedGrams))"></span>
                        <span class="catalog-price-unit" x-text="'/ ' + getGramLabel(selectedGrams)"></span>
                    </div>
                    <div class="catalog-price-sub" x-text="'Rp ' + formatPrice(product.selling_price) + ' / gram'"></div>

                    <div class="catalog-portion-group" role="group" aria-label="Pilih porsi berat">
                        <template x-for="br in product.gram_breakdowns" :key="br.qty">
                            <button type="button"
                                    class="catalog-portion-btn"
                                    :class="selectedGrams === br.qty ? 'is-active' : ''"
                                    @click="selectedGrams = br.qty">
                                <span class="catalog-portion-weight" x-text="br.label"></span>
                                <span class="catalog-portion-price" x-text="'Rp ' + formatPrice(br.price)"></span>
                                <span class="catalog-portion-save" x-show="br.save_pct > 0" x-text="'Hemat ' + br.save_pct + '%'"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            <template x-if="product.price_unit !== 'gram'">
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main"
                              x-text="'Rp ' + formatPrice((product.promo && product.promo.promo_price < product.selling_price) ? product.promo.promo_price : product.selling_price)"></span>
                        <span class="catalog-price-unit" x-text="'/ ' + product.price_unit"></span>
                    </div>
                    <div class="catalog-price-strike"
                         x-show="product.promo && product.promo.promo_price < product.selling_price"
                         x-text="'Rp ' + formatPrice(product.selling_price) + ' / ' + product.price_unit"></div>
                    <div class="catalog-price-sub" x-show="product.price_unit === 'kg'">
                        Tersedia 1/2 kg: Rp <span x-text="formatPrice(Math.round(product.selling_price / 2))"></span>
                    </div>
                </div>
            </template>

            {{-- Wholesale / Tier Info --}}
            <div class="catalog-wholesale-box" x-show="product.has_wholesale && product.price_tiers && product.price_tiers.length > 0">
                <div class="catalog-wholesale-title">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                    <span>Harga Grosir</span>
                </div>
                <div class="catalog-wholesale-list" x-text="formatWholesaleSummary(product)"></div>
            </div>
        </div>

        {{-- Card Footer Actions --}}
        <div class="catalog-card-footer">
            <a :href="buildWhatsappUrl(product, selectedGrams)"
               target="_blank"
               rel="noopener noreferrer"
               class="catalog-btn catalog-btn--wa"
               :class="orderMode === 'takeaway' ? 'catalog-btn--primary-wa' : 'catalog-btn--secondary-wa'"
               :id="'{{ $idPrefix }}product-wa-btn-' + product.id">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                <span>Pesan via WhatsApp</span>
            </a>

            <div class="catalog-footer-pair">
                <a :href="product.detail_url"
                   class="catalog-btn catalog-btn--detail"
                   :id="'{{ $idPrefix }}product-detail-btn-' + product.id">
                    Detail
                </a>

                <button type="button"
                        class="catalog-btn"
                        :class="getBranchStatus(product.branch_status) === 'empty'
                            ? 'catalog-btn--disabled'
                            : (orderMode === 'delivery' ? 'catalog-btn--cart-primary' : 'catalog-btn--cart-subtle')"
                        :disabled="getBranchStatus(product.branch_status) === 'empty'"
                        @click="addProductToCart(product, selectedGrams)"
                        :id="'{{ $idPrefix }}product-add-cart-btn-' + product.id">
                    <i class="fa-solid fa-cart-plus" aria-hidden="true" x-show="getBranchStatus(product.branch_status) !== 'empty'"></i>
                    <span x-text="getBranchStatus(product.branch_status) === 'empty' ? 'Stok Habis' : '+ Keranjang'"></span>
                </button>
            </div>
        </div>
    </article>
@else
    @php
        $priceUnit = (string) $product->price_unit;
        $basePrice = (int) $product->selling_price;
        if (isset($product->is_free_shipping)) {
            $isFreeShipping = (bool) $product->is_free_shipping;
        } else {
            $freeShippingIds = json_decode($shop_settings['free_shipping_product_ids'] ?? '[]', true) ?: [];
            $isFreeShipping = in_array((int) $product->id, array_map('intval', $freeShippingIds), true);
        }

        if (isset($product->clean_tiers) && is_array($product->clean_tiers)) {
            $cleanTiers = $product->clean_tiers;
        } else {
            $cleanTiers = [];
            if (!empty($product->price_tiers) && is_array($product->price_tiers)) {
                foreach ($product->price_tiers as $tier) {
                    if (!isset($tier['price']) || $tier['price'] === '') {
                        continue;
                    }
                    $cleanTiers[] = [
                        'min_qty' => isset($tier['min_qty']) && $tier['min_qty'] !== '' ? (float) $tier['min_qty'] : null,
                        'max_qty' => isset($tier['max_qty']) && $tier['max_qty'] !== '' ? (float) $tier['max_qty'] : null,
                        'price' => (int) $tier['price'],
                    ];
                }
                usort($cleanTiers, fn ($a, $b) => ($a['min_qty'] ?? 0) <=> ($b['min_qty'] ?? 0));
            }
        }

        if (isset($product->gram_breakdowns) && is_array($product->gram_breakdowns)) {
            $gramBreakdowns = $product->gram_breakdowns;
        } else {
            $gramBreakdowns = [];
            if ($priceUnit === 'gram') {
                $portions = [
                    ['qty' => 250,  'label' => '250g'],
                    ['qty' => 500,  'label' => '500g'],
                    ['qty' => 1000, 'label' => '1 kg'],
                ];
                foreach ($portions as $br) {
                    $qty = $br['qty'];
                    $unitPrice = $basePrice;
                    foreach ($cleanTiers as $tier) {
                        $min = $tier['min_qty'] ?? 0.0;
                        $max = $tier['max_qty'] ?? INF;
                        if ($qty >= $min && $qty <= $max) {
                            $unitPrice = (int) $tier['price'];
                            break;
                        }
                    }
                    $totalPrice = $unitPrice * $qty;
                    $normalTotal = $basePrice * $qty;
                    $savePct = ($normalTotal > 0 && $totalPrice < $normalTotal)
                        ? (int) round((($normalTotal - $totalPrice) / $normalTotal) * 100)
                        : 0;
                    $gramBreakdowns[] = [
                        'qty' => $qty,
                        'label' => $br['label'],
                        'price' => $totalPrice,
                        'per_gram_price' => $unitPrice,
                        'save_pct' => $savePct,
                    ];
                }
            }
        }

        $branchStatusMap = $product->branch_status ?? ['cianjur' => 'available', 'ciranjang' => 'available', 'all' => 'available'];
        $relImageUrl = $product->image_path ? '/storage/' . ltrim((string) $product->image_path, '/') : null;
        $relDetailUrl = '/shop/product/' . $product->id;

        $cardPayload = [
            'id' => (int) $product->id,
            'sku' => (string) $product->sku,
            'name' => (string) $product->name,
            'category' => (string) ($product->category ?? ''),
            'selling_price' => $basePrice,
            'price_unit' => $priceUnit,
            'image_path' => (string) ($product->image_path ?? ''),
            'image_url' => $relImageUrl,
            'weight_grams' => (int) ($product->weight_grams ?? 500),
            'price_tiers' => $cleanTiers,
            'gram_breakdowns' => $gramBreakdowns,
            'has_wholesale' => count($cleanTiers) > 0,
            'promo' => $product->promo ?? null,
            'branch_status' => $branchStatusMap,
        ];
    @endphp

    <article class="catalog-card {{ isset($isFeatured) && $isFeatured ? 'catalog-card--featured' : '' }}"
             id="featured-card-{{ $product->id }}"
             x-data="{ item: {{ json_encode($cardPayload) }}, selectedGrams: 500 }"
             :class="getBranchStatus(item.branch_status) === 'empty' ? 'catalog-card--empty' : ''">

        <div class="catalog-card-media">
            <a href="{{ $relDetailUrl }}" class="catalog-card-img-link" aria-label="Lihat detail {{ $product->name }}">
                @if($relImageUrl)
                    <img src="{{ $relImageUrl }}"
                         alt="{{ $product->name }}"
                         class="catalog-card-img"
                         loading="lazy"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                @endif
                <div class="catalog-card-placeholder" style="{{ $relImageUrl ? 'display:none;' : 'display:flex;' }}">
                    <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    <span>Pusat Kurma</span>
                </div>
            </a>

            <div class="catalog-card-top-badges">
                @if(!empty($product->promo['badge']))
                    <span class="catalog-pill-badge catalog-pill-badge--promo">{{ $product->promo['badge'] }}</span>
                @endif
                @if(isset($isFeatured) && $isFeatured)
                    <span class="catalog-pill-badge catalog-pill-badge--featured">Unggulan</span>
                @endif
                @if($isFreeShipping)
                    <span class="catalog-pill-badge catalog-pill-badge--shipping">Gratis Ongkir</span>
                @endif
            </div>

            <div class="catalog-card-quick-actions">
                <button type="button"
                        class="catalog-icon-btn"
                        data-wishlist-id="{{ $product->id }}"
                        @click.stop="handleWishlist(item)"
                        title="Simpan ke Wishlist"
                        aria-label="Simpan {{ $product->name }} ke wishlist">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                </button>
                <button type="button"
                        class="catalog-icon-btn"
                        data-compare-id="{{ $product->id }}"
                        @click.stop="handleCompare(item)"
                        title="Bandingkan Produk"
                        aria-label="Bandingkan {{ $product->name }}">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                </button>
            </div>

            <div class="catalog-stock-badge"
                 :class="'catalog-stock-badge--' + getBranchStatus(item.branch_status)">
                <span class="catalog-stock-dot" aria-hidden="true"></span>
                <span x-text="getStockStatusLabel(item.branch_status)"></span>
            </div>
        </div>

        <div class="catalog-card-body">
            @if($product->category)
                <div class="catalog-card-category">{{ $product->category }}</div>
            @endif

            <h3 class="catalog-card-title">
                <a href="{{ $relDetailUrl }}">{{ $product->name }}</a>
            </h3>

            @if($priceUnit === 'gram')
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main" x-text="'Rp ' + formatPrice(getGramTotalPrice(item, selectedGrams))"></span>
                        <span class="catalog-price-unit" x-text="'/ ' + getGramLabel(selectedGrams)"></span>
                    </div>
                    <div class="catalog-price-sub">Rp {{ number_format($basePrice, 0, ',', '.') }} / gram</div>

                    <div class="catalog-portion-group" role="group" aria-label="Pilih porsi berat">
                        @foreach($gramBreakdowns as $br)
                            <button type="button"
                                    class="catalog-portion-btn"
                                    :class="selectedGrams === {{ $br['qty'] }} ? 'is-active' : ''"
                                    @click="selectedGrams = {{ $br['qty'] }}">
                                <span class="catalog-portion-weight">{{ $br['label'] }}</span>
                                <span class="catalog-portion-price">Rp {{ number_format($br['price'], 0, ',', '.') }}</span>
                                @if($br['save_pct'] > 0)
                                    <span class="catalog-portion-save">Hemat {{ $br['save_pct'] }}%</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main">
                            Rp {{ number_format((!empty($product->promo) && $product->promo['promo_price'] < $basePrice) ? $product->promo['promo_price'] : $basePrice, 0, ',', '.') }}
                        </span>
                        <span class="catalog-price-unit">/ {{ $priceUnit }}</span>
                    </div>
                    @if(!empty($product->promo) && $product->promo['promo_price'] < $basePrice)
                        <div class="catalog-price-strike">Rp {{ number_format($basePrice, 0, ',', '.') }} / {{ $priceUnit }}</div>
                    @endif
                    @if($priceUnit === 'kg')
                        <div class="catalog-price-sub">Tersedia 1/2 kg: Rp {{ number_format((int) round($basePrice / 2), 0, ',', '.') }}</div>
                    @endif
                </div>
            @endif

            @if(count($cleanTiers) > 0)
                <div class="catalog-wholesale-box">
                    <div class="catalog-wholesale-title">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                        <span>Harga Grosir</span>
                    </div>
                    <div class="catalog-wholesale-list" x-text="formatWholesaleSummary(item)"></div>
                </div>
            @endif
        </div>

        <div class="catalog-card-footer">
            <a :href="buildWhatsappUrl(item, selectedGrams)"
               target="_blank"
               rel="noopener noreferrer"
               class="catalog-btn catalog-btn--wa"
               :class="orderMode === 'takeaway' ? 'catalog-btn--primary-wa' : 'catalog-btn--secondary-wa'">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                <span>Pesan via WhatsApp</span>
            </a>

            <div class="catalog-footer-pair">
                <a href="{{ $relDetailUrl }}" class="catalog-btn catalog-btn--detail">
                    Detail
                </a>
                <button type="button"
                        class="catalog-btn"
                        :class="getBranchStatus(item.branch_status) === 'empty'
                            ? 'catalog-btn--disabled'
                            : (orderMode === 'delivery' ? 'catalog-btn--cart-primary' : 'catalog-btn--cart-subtle')"
                        :disabled="getBranchStatus(item.branch_status) === 'empty'"
                        @click="addProductToCart(item, selectedGrams)">
                    <i class="fa-solid fa-cart-plus" aria-hidden="true" x-show="getBranchStatus(item.branch_status) !== 'empty'"></i>
                    <span x-text="getBranchStatus(item.branch_status) === 'empty' ? 'Stok Habis' : '+ Keranjang'"></span>
                </button>
            </div>
        </div>
    </article>
@endif
