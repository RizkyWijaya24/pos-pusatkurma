@php
    $isAlpine = $alpineMode ?? false;
    $idPrefix = $cardIdPrefix ?? '';
@endphp

@if($isAlpine)
    <article class="catalog-card"
             :class="{ 'catalog-card--featured': product.is_featured, 'catalog-card--empty': getBranchStatus(product.branch_status) === 'empty' }"
             :id="'{{ $idPrefix }}product-card-' + product.id"
             x-data="{ selectedGrams: 500 }">

        {{-- Media Thumbnail (aspect-square object-cover) --}}
        <div class="catalog-card-media">
            <a :href="product.detail_url" class="catalog-card-img-link" :aria-label="'Lihat detail ' + product.name">
                <template x-if="product.image_url">
                    <img :src="product.image_url"
                         :alt="product.name + ' - Pusat Kurma Al Karim'"
                         class="catalog-card-img"
                         width="400"
                         height="400"
                         loading="lazy"
                         decoding="async"
                         x-on:error="$el.style.display='none'; $el.nextElementSibling.style.display='flex';">
                </template>
                <div class="catalog-card-placeholder" :style="product.image_url ? 'display:none;' : 'display:flex;'">
                    <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    <span>Pusat Kurma Al Karim</span>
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

            {{-- Bottom Left Safe Stock Status Badge (No Stock Count) --}}
            <div class="catalog-stock-badge"
                 :class="'catalog-stock-badge--' + getBranchStatus(product.branch_status)">
                <span class="catalog-stock-dot" aria-hidden="true"></span>
                <span x-text="getStockStatusLabel(product.branch_status)"></span>
            </div>
        </div>

        {{-- Card Content --}}
        <div class="catalog-card-body">
            <div class="catalog-card-category" x-show="product.category" x-text="product.category"></div>

            <h3 class="catalog-card-title capitalize">
                <a :href="product.detail_url" x-text="product.name"></a>
            </h3>

            {{-- Price Block (Retail Only — No Wholesale Tiers Leaked) --}}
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

            {{-- Non-Numeric Wholesale Availability Notice --}}
            <div class="catalog-wholesale-box" x-show="product.has_wholesale">
                <div class="catalog-wholesale-title">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                    <span>Tersedia Harga Grosir — Tanya Admin via WA</span>
                </div>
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
        $isArr = is_array($product);
        $pId = (int) ($isArr ? $product['id'] : $product->id);
        $pSku = (string) ($isArr ? ($product['sku'] ?? '') : ($product->sku ?? ''));
        $pName = (string) ($isArr ? $product['name'] : $product->name);
        $pTitle = \Illuminate\Support\Str::title($pName);
        $pCategory = (string) ($isArr ? ($product['category'] ?? '') : ($product->category ?? ''));
        $priceUnit = (string) ($isArr ? $product['price_unit'] : $product->price_unit);
        $basePrice = (int) ($isArr ? $product['selling_price'] : $product->selling_price);
        $pImagePath = (string) ($isArr ? ($product['image_path'] ?? '') : ($product->image_path ?? ''));
        $relImageUrl = $isArr
            ? ($product['image_url'] ?? ($pImagePath !== '' ? '/storage/' . ltrim($pImagePath, '/') : null))
            : ($pImagePath !== '' ? '/storage/' . ltrim($pImagePath, '/') : null);
        $pWeightGrams = (int) ($isArr ? ($product['weight_grams'] ?? 500) : ($product->weight_grams ?? 500));
        $pPromo = $isArr ? ($product['promo'] ?? null) : ($product->promo ?? null);
        $pIsFeatured = isset($isFeatured)
            ? (bool) $isFeatured
            : (bool) ($isArr ? ($product['is_featured'] ?? false) : false);
        $isFreeShipping = $isArr
            ? (bool) ($product['is_free_shipping'] ?? false)
            : (bool) ($product->is_free_shipping ?? false);
        $hasWholesale = $isArr
            ? (bool) ($product['has_wholesale'] ?? false)
            : (bool) ($product->has_wholesale ?? (!empty($product->price_tiers) && is_array($product->price_tiers) && count($product->price_tiers) > 0));

        $gramBreakdowns = $isArr
            ? ($product['gram_breakdowns'] ?? [])
            : ($product->gram_breakdowns ?? []);
        if ($priceUnit === 'gram' && empty($gramBreakdowns)) {
            $gramBreakdowns = [
                ['qty' => 250, 'label' => '250g', 'price' => $basePrice * 250, 'per_gram_price' => $basePrice, 'save_pct' => 0],
                ['qty' => 500, 'label' => '500g', 'price' => $basePrice * 500, 'per_gram_price' => $basePrice, 'save_pct' => 0],
                ['qty' => 1000, 'label' => '1 kg', 'price' => $basePrice * 1000, 'per_gram_price' => $basePrice, 'save_pct' => 0],
            ];
        }

        $branchStatusMap = $isArr
            ? ($product['branch_status'] ?? ['cianjur' => 'available', 'ciranjang' => 'available', 'all' => 'available'])
            : ($product->branch_status ?? ['cianjur' => 'available', 'ciranjang' => 'available', 'all' => 'available']);
        $overallStatus = $branchStatusMap['all'] ?? 'available';
        $overallLabel = $overallStatus === 'available'
            ? 'Tersedia'
            : ($overallStatus === 'low' ? 'Stok Menipis' : 'Habis');

        $relDetailUrl = $isArr
            ? ($product['detail_url'] ?? ('/shop/produk/' . rawurlencode((string) ($product['slug'] ?? $pId))))
            : ($product->detail_url ?? $product->shop_url);

        $waNumberCard = $whatsappNumber ?? preg_replace('/\D+/', '', (string) ($shop_settings['shop_whatsapp'] ?? '6282396572250'));
        if (str_starts_with($waNumberCard, '0')) {
            $waNumberCard = '62' . substr($waNumberCard, 1);
        }
        $defaultQtyLabel = $priceUnit === 'gram' ? '500g' : ('1 ' . $priceUnit);
        $ssrWaHref = 'https://wa.me/' . $waNumberCard . '?text=' . rawurlencode(
            "Halo Admin Pusat Kurma Al Karim, saya ingin memesan:\n- Produk: *{$pTitle}* ({$defaultQtyLabel})\n\nMohon konfirmasi ketersediaan, cabang pengambilan atau ongkir, dan total pembayarannya. Terima kasih."
        );

        // Safe client payload — ZERO price_tiers, ZERO cost_price, ZERO exact stock count
        $cardPayload = [
            'id' => $pId,
            'sku' => $pSku,
            'name' => $pName,
            'category' => $pCategory,
            'selling_price' => $basePrice,
            'price_unit' => $priceUnit,
            'image_path' => $pImagePath,
            'image_url' => $relImageUrl,
            'weight_grams' => $pWeightGrams,
            'gram_breakdowns' => $gramBreakdowns,
            'has_wholesale' => $hasWholesale,
            'promo' => $pPromo,
            'branch_status' => $branchStatusMap,
        ];
    @endphp

    <article class="catalog-card {{ $pIsFeatured ? 'catalog-card--featured' : '' }} {{ $overallStatus === 'empty' ? 'catalog-card--empty' : '' }}"
             id="{{ $idPrefix }}ssr-card-{{ $pId }}"
             x-data="{ item: {{ json_encode($cardPayload, JSON_UNESCAPED_UNICODE) }}, selectedGrams: 500 }"
             :class="getBranchStatus(item.branch_status) === 'empty' ? 'catalog-card--empty' : ''">

        <div class="catalog-card-media">
            <a href="{{ $relDetailUrl }}" class="catalog-card-img-link" aria-label="Lihat detail {{ $pTitle }}">
                @if($relImageUrl)
                    <img src="{{ $relImageUrl }}"
                         alt="{{ $pTitle }} - Pusat Kurma Al Karim"
                         class="catalog-card-img"
                         width="400"
                         height="400"
                         loading="lazy"
                         decoding="async"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                @endif
                <div class="catalog-card-placeholder" style="{{ $relImageUrl ? 'display:none;' : 'display:flex;' }}">
                    <i class="fa-solid fa-seedling" aria-hidden="true"></i>
                    <span>Pusat Kurma Al Karim</span>
                </div>
            </a>

            <div class="catalog-card-top-badges">
                @if(!empty($pPromo['badge']))
                    <span class="catalog-pill-badge catalog-pill-badge--promo">{{ $pPromo['badge'] }}</span>
                @endif
                @if($pIsFeatured)
                    <span class="catalog-pill-badge catalog-pill-badge--featured">Unggulan</span>
                @endif
                @if($isFreeShipping)
                    <span class="catalog-pill-badge catalog-pill-badge--shipping">Gratis Ongkir</span>
                @endif
            </div>

            <div class="catalog-card-quick-actions">
                <button type="button"
                        class="catalog-icon-btn"
                        data-wishlist-id="{{ $pId }}"
                        @click.stop="handleWishlist(item)"
                        title="Simpan ke Wishlist"
                        aria-label="Simpan {{ $pTitle }} ke wishlist">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                </button>
                <button type="button"
                        class="catalog-icon-btn"
                        data-compare-id="{{ $pId }}"
                        @click.stop="handleCompare(item)"
                        title="Bandingkan Produk"
                        aria-label="Bandingkan {{ $pTitle }}">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                </button>
            </div>

            <div class="catalog-stock-badge catalog-stock-badge--{{ $overallStatus }}"
                 :class="'catalog-stock-badge--' + getBranchStatus(item.branch_status)">
                <span class="catalog-stock-dot" aria-hidden="true"></span>
                <span x-text="getStockStatusLabel(item.branch_status)">{{ $overallLabel }}</span>
            </div>
        </div>

        <div class="catalog-card-body">
            @if($pCategory !== '')
                <div class="catalog-card-category">{{ \Illuminate\Support\Str::title($pCategory) }}</div>
            @endif

            <h3 class="catalog-card-title capitalize">
                <a href="{{ $relDetailUrl }}">{{ $pTitle }}</a>
            </h3>

            @if($priceUnit === 'gram')
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main" x-text="'Rp ' + formatPrice(getGramTotalPrice(item, selectedGrams))">Rp {{ number_format($basePrice * 500, 0, ',', '.') }}</span>
                        <span class="catalog-price-unit" x-text="'/ ' + getGramLabel(selectedGrams)">/ 500g</span>
                    </div>
                    <div class="catalog-price-sub">Rp {{ number_format($basePrice, 0, ',', '.') }} / gram</div>

                    <div class="catalog-portion-group" role="group" aria-label="Pilih porsi berat">
                        @foreach($gramBreakdowns as $br)
                            <button type="button"
                                    class="catalog-portion-btn {{ $br['qty'] === 500 ? 'is-active' : '' }}"
                                    :class="selectedGrams === {{ $br['qty'] }} ? 'is-active' : ''"
                                    @click="selectedGrams = {{ $br['qty'] }}">
                                <span class="catalog-portion-weight">{{ $br['label'] }}</span>
                                <span class="catalog-portion-price">Rp {{ number_format($br['price'], 0, ',', '.') }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="catalog-price-section">
                    <div class="catalog-price-main-row">
                        <span class="catalog-price-main">
                            Rp {{ number_format((!empty($pPromo) && ($pPromo['promo_price'] ?? $basePrice) < $basePrice) ? $pPromo['promo_price'] : $basePrice, 0, ',', '.') }}
                        </span>
                        <span class="catalog-price-unit">/ {{ $priceUnit }}</span>
                    </div>
                    @if(!empty($pPromo) && ($pPromo['promo_price'] ?? $basePrice) < $basePrice)
                        <div class="catalog-price-strike">Rp {{ number_format($basePrice, 0, ',', '.') }} / {{ $priceUnit }}</div>
                    @endif
                    @if($priceUnit === 'kg')
                        <div class="catalog-price-sub">Tersedia 1/2 kg: Rp {{ number_format((int) round($basePrice / 2), 0, ',', '.') }}</div>
                    @endif
                </div>
            @endif

            @if($hasWholesale)
                <div class="catalog-wholesale-box">
                    <div class="catalog-wholesale-title">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                        <span>Tersedia Harga Grosir — Tanya Admin via WA</span>
                    </div>
                </div>
            @endif
        </div>

        <div class="catalog-card-footer">
            <a href="{{ $ssrWaHref }}"
               :href="buildWhatsappUrl(item, selectedGrams)"
               target="_blank"
               rel="noopener noreferrer"
               class="catalog-btn catalog-btn--wa catalog-btn--secondary-wa"
               :class="orderMode === 'takeaway' ? 'catalog-btn--primary-wa' : 'catalog-btn--secondary-wa'">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                <span>Pesan via WhatsApp</span>
            </a>

            <div class="catalog-footer-pair">
                <a href="{{ $relDetailUrl }}" class="catalog-btn catalog-btn--detail">
                    Detail
                </a>
                <button type="button"
                        class="catalog-btn {{ $overallStatus === 'empty' ? 'catalog-btn--disabled' : 'catalog-btn--cart-primary' }}"
                        :class="getBranchStatus(item.branch_status) === 'empty'
                            ? 'catalog-btn--disabled'
                            : (orderMode === 'delivery' ? 'catalog-btn--cart-primary' : 'catalog-btn--cart-subtle')"
                        :disabled="getBranchStatus(item.branch_status) === 'empty'"
                        {{ $overallStatus === 'empty' ? 'disabled' : '' }}
                        @click="addProductToCart(item, selectedGrams)">
                    <i class="fa-solid fa-cart-plus" aria-hidden="true" x-show="getBranchStatus(item.branch_status) !== 'empty'"></i>
                    <span x-text="getBranchStatus(item.branch_status) === 'empty' ? 'Stok Habis' : '+ Keranjang'">{{ $overallStatus === 'empty' ? 'Stok Habis' : '+ Keranjang' }}</span>
                </button>
            </div>
        </div>
    </article>
@endif
