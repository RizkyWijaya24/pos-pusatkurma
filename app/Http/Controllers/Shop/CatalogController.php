<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductStock;
use App\Models\Setting;
use App\Models\StockLocation;
use App\Support\PosCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;


class CatalogController extends Controller
{
    /** In-request cache for online location — avoids duplicate queries per request. */
    private static ?StockLocation $cachedOnlineLocation = null;
    private static bool $locationResolved = false;

    /**
     * Temukan atau tentukan "Cabang Rumah" sebagai sumber stok utama toko.
     * Cached within the request to prevent multiple identical DB queries.
     */
    private function getOnlineLocation(): ?StockLocation
    {
        if (!self::$locationResolved) {
            self::$cachedOnlineLocation = StockLocation::where('name', 'Cabang Rumah')
                ->where('is_active', true)
                ->first();
            self::$locationResolved = true;
        }
        return self::$cachedOnlineLocation;
    }

    /**
     * Resolve 2 cabang publik utama untuk switcher katalog (/shop).
     */
    private function resolvePublicBranches(): array
    {
        $locations = StockLocation::where('is_active', true)->get();

        $cianjurLoc = $locations->first(function ($loc) {
            $name = strtolower($loc->name);
            return str_contains($name, 'cianjur') || str_contains($name, 'muka');
        });

        $ciranjangLoc = $locations->first(function ($loc) {
            return str_contains(strtolower($loc->name), 'ciranjang');
        });

        return [
            'cianjur' => [
                'key' => 'cianjur',
                'label' => 'Cianjur Kota Muka',
                'subtitle' => 'Cabang Kota Muka, Cianjur',
                'location_id' => $cianjurLoc?->id,
            ],
            'ciranjang' => [
                'key' => 'ciranjang',
                'label' => 'Ciranjang',
                'subtitle' => 'Cabang Ciranjang, Cianjur',
                'location_id' => $ciranjangLoc?->id,
            ],
        ];
    }

    /**
     * Konversi kuantitas stok menjadi status publik yang aman tanpa membocorkan angka stok pasti.
     */
    private function computeStockStatus(float $qty, string $priceUnit): string
    {
        if ($qty <= 0) {
            return 'empty';
        }

        if ($priceUnit === 'gram') {
            return $qty <= 1000 ? 'low' : 'available';
        }

        return $qty <= 10 ? 'low' : 'available';
    }

    /**
     * Normalisasi nomor WhatsApp admin toko ke format internasional 628...
     */
    private function normalizeWhatsappNumber(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if ($digits === '') {
            return '6281234567890';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        return $digits;
    }

    /**
     * Hitung breakdown porsi eceran untuk produk berbasis gram (tanpa membocorkan tier grosir).
     */
    private function buildGramBreakdowns(int $basePrice): array
    {
        $portions = [
            ['qty' => 250,  'label' => '250g', 'abbr' => '1/4 kg'],
            ['qty' => 500,  'label' => '500g', 'abbr' => '1/2 kg'],
            ['qty' => 1000, 'label' => '1 kg', 'abbr' => ''],
        ];

        foreach ($portions as $i => $portion) {
            $qty = $portion['qty'];
            $totalPrice = $basePrice * $qty;
            $portions[$i]['price'] = $totalPrice;
            $portions[$i]['per_gram_price'] = $basePrice;
            $portions[$i]['save_pct'] = 0;
        }

        return $portions;
    }

    /**
     * Ambil peta slug kategori (lowercase name => slug) untuk URL /shop/kategori/{slug}.
     *
     * @return array<string, string>
     */
    private function resolveCategorySlugMap(): array
    {
        if (!Schema::hasTable('categories') || !Category::hasSlugColumn()) {
            return [];
        }

        return Category::query()
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->get(['name', 'slug'])
            ->mapWithKeys(fn ($c) => [strtolower(trim((string) $c->name)) => (string) $c->slug])
            ->all();
    }

    /**
     * Bangun dan cache seluruh katalog publik /shop di File Cache (0 query DB saat cache hit).
     * Mematuhi aturan bisnis ketat:
     * - Hanya produk aktif, aktif di shop, selling_price > 0, bukan kategori internal
     * - Tidak pernah mengekspos cost_price, reseller_price, price_tiers (grosir), maupun angka stok pasti
     */
    private function getCachedShopCatalog(): ?array
    {
        $version = PosCache::productsVersion();
        $cacheKey = "shop_catalog_seo_v2_{$version}";
        $backupKey = 'shop_catalog_seo_stale_backup_v2';

        try {
            $cached = Cache::store('file')->remember($cacheKey, 3600, function () {
                $onlineLocation = $this->getOnlineLocation();
                $branches = $this->resolvePublicBranches();
                $hasSlug = Product::hasSlugColumn();

                $selectCols = [
                    'id',
                    'sku',
                    'name',
                    'category',
                    'selling_price',
                    'price_unit',
                    'image_path',
                    'price_tiers',
                    'weight_grams',
                    'is_bundle',
                ];
                if ($hasSlug) {
                    $selectCols[] = 'slug';
                }

                $allProducts = Product::publicCatalog()
                    ->orderBy('name', 'asc')
                    ->get($selectCols);

                $bundleProducts = $allProducts->where('is_bundle', true);
                if ($bundleProducts->isNotEmpty()) {
                    $bundleProducts->load('bundleItems');
                }

                $locationIds = collect($branches)->pluck('location_id')->filter()->values()->all();
                $stockProductIds = $allProducts->pluck('id')->all();
                if ($bundleProducts->isNotEmpty()) {
                    $componentIds = $bundleProducts->flatMap(fn ($b) => $b->bundleItems->pluck('product_id'))->all();
                    $stockProductIds = array_values(array_unique(array_merge($stockProductIds, $componentIds)));
                }

                $stockMap = [];
                if (!empty($locationIds) && !empty($stockProductIds)) {
                    $stocks = ProductStock::whereIn('location_id', $locationIds)
                        ->whereIn('product_id', $stockProductIds)
                        ->get(['product_id', 'location_id', 'stock']);

                    foreach ($stocks as $row) {
                        $stockMap["{$row->product_id}_{$row->location_id}"] = (float) $row->stock;
                    }
                }

                $featuredIds = array_map('intval', json_decode(Setting::get('featured_product_ids', '[]'), true) ?: []);
                $freeShippingIds = array_map('intval', json_decode(Setting::get('free_shipping_product_ids', '[]'), true) ?: []);
                $promoService = app(\App\Services\PromoService::class);
                $activeAutoPromos = $promoService->getActiveAutoPromos('shop');
                $categorySlugMap = $this->resolveCategorySlugMap();

                $categories = $allProducts
                    ->pluck('category')
                    ->filter(fn ($c) => is_string($c) && trim($c) !== '')
                    ->map(fn ($c) => trim($c))
                    ->unique(fn ($c) => strtolower($c))
                    ->sort()
                    ->values();

                $categoryCounts = [];
                foreach ($allProducts as $p) {
                    $cName = trim((string) ($p->category ?? ''));
                    if ($cName !== '') {
                        $k = strtolower($cName);
                        $categoryCounts[$k] = ($categoryCounts[$k] ?? 0) + 1;
                    }
                }

                $categoryItems = [];
                $usedCatSlugs = [];
                foreach ($categories as $catName) {
                    $k = strtolower($catName);
                    $catSlug = $categorySlugMap[$k] ?? Str::slug($catName);
                    if ($catSlug === '' || isset($usedCatSlugs[$catSlug])) {
                        continue;
                    }
                    $usedCatSlugs[$catSlug] = true;
                    $categoryItems[] = [
                        'name' => $catName,
                        'label' => Str::title($catName),
                        'slug' => $catSlug,
                        'url' => '/shop/kategori/' . rawurlencode($catSlug),
                        'count' => (int) ($categoryCounts[$k] ?? 0),
                    ];
                }

                $branchStatusByProduct = [];
                $catalogProducts = [];

                foreach ($allProducts as $product) {
                    $branchStatus = [];
                    $totalQty = 0.0;
                    foreach ($branches as $branchKey => $branchInfo) {
                        $locId = $branchInfo['location_id'];
                        if (!$locId) {
                            $branchStatus[$branchKey] = 'empty';
                            continue;
                        }

                        if ($product->is_bundle) {
                            if ($product->bundleItems->isEmpty()) {
                                $qty = 0.0;
                            } else {
                                $virtualStocks = $product->bundleItems->map(function ($item) use ($stockMap, $locId) {
                                    $componentQty = (float) ($stockMap["{$item->product_id}_{$locId}"] ?? 0.0);
                                    return $item->quantity > 0 ? floor($componentQty / $item->quantity) : 0.0;
                                });
                                $qty = (float) $virtualStocks->min();
                            }
                        } else {
                            $qty = (float) ($stockMap["{$product->id}_{$locId}"] ?? 0.0);
                        }

                        $totalQty += $qty;
                        $branchStatus[$branchKey] = $this->computeStockStatus($qty, (string) $product->price_unit);
                    }

                    $branchStatus['all'] = $this->computeStockStatus($totalQty, (string) $product->price_unit);
                    $branchStatusByProduct[$product->id] = $branchStatus;

                    $hasWholesale = !empty($product->price_tiers) && is_array($product->price_tiers) && count($product->price_tiers) > 0;
                    $isFeatured = in_array((int) $product->id, $featuredIds, true);
                    $isFreeShipping = in_array((int) $product->id, $freeShippingIds, true);
                    $basePrice = (int) $product->selling_price;
                    $priceUnit = (string) $product->price_unit;
                    $resolvedPromo = $promoService->resolveProductPromo($product, $activeAutoPromos, false);
                    $productSlug = ($hasSlug && filled($product->slug)) ? (string) $product->slug : (string) $product->id;
                    $catNameClean = trim((string) ($product->category ?? ''));
                    $catSlug = $catNameClean !== ''
                        ? ($categorySlugMap[strtolower($catNameClean)] ?? Str::slug($catNameClean))
                        : '';

                    $catalogProducts[] = [
                        'id' => (int) $product->id,
                        'slug' => $productSlug,
                        'sku' => (string) $product->sku,
                        'name' => (string) $product->name,
                        'category' => $catNameClean,
                        'category_slug' => $catSlug,
                        'selling_price' => $basePrice,
                        'price_unit' => $priceUnit,
                        'image_path' => (string) ($product->image_path ?? ''),
                        'image_url' => $product->image_path ? '/storage/' . ltrim((string) $product->image_path, '/') : null,
                        'weight_grams' => (int) ($product->weight_grams ?? 500),
                        'gram_breakdowns' => $priceUnit === 'gram' ? $this->buildGramBreakdowns($basePrice) : [],
                        'is_featured' => $isFeatured,
                        'is_free_shipping' => $isFreeShipping,
                        'has_wholesale' => $hasWholesale,
                        'promo' => $resolvedPromo,
                        'detail_url' => '/shop/produk/' . rawurlencode($productSlug),
                        'branch_status' => $branchStatus,
                    ];
                }

                $catalogById = collect($catalogProducts)->keyBy('id');

                $featuredProducts = collect();
                if (!empty($featuredIds)) {
                    $featuredProducts = $allProducts
                        ->whereIn('id', $featuredIds)
                        ->take(8)
                        ->values()
                        ->map(function ($product) use ($branchStatusByProduct, $catalogById) {
                            $pre = $catalogById->get($product->id, []);
                            $product->branch_status = $branchStatusByProduct[$product->id] ?? [
                                'cianjur' => 'empty',
                                'ciranjang' => 'empty',
                                'all' => 'empty',
                            ];
                            $product->promo = $pre['promo'] ?? null;
                            $product->is_free_shipping = $pre['is_free_shipping'] ?? false;
                            $product->has_wholesale = (bool) ($pre['has_wholesale'] ?? false);
                            $product->gram_breakdowns = $pre['gram_breakdowns'] ?? [];
                            $product->detail_url = $pre['detail_url'] ?? $product->shop_url;
                            return $product;
                        });
                }

                $banners = Banner::active()->get([
                    'id',
                    'title',
                    'subtitle',
                    'image_path',
                    'badge_text',
                    'button_text',
                    'button_url',
                    'bg_from',
                    'bg_to',
                    'sort_order',
                ]);
                $whatsappNumber = $this->normalizeWhatsappNumber(Setting::get('shop_whatsapp', '6281234567890'));
                $totalCatalogCount = count($catalogProducts);

                return compact(
                    'categories',
                    'categoryItems',
                    'onlineLocation',
                    'featuredProducts',
                    'banners',
                    'catalogProducts',
                    'branches',
                    'whatsappNumber',
                    'totalCatalogCount'
                );
            });

            Cache::store('file')->put($backupKey, $cached, 86400);
            return $cached;
        } catch (\Throwable $e) {
            return Cache::store('file')->get($backupKey);
        }
    }

    private function maintenanceResponse()
    {
        $whatsapp = Setting::get('shop_whatsapp', '6281234567890');
        $shopName = Setting::get('shop_name', 'Pusat Kurma Al Karim');
        $shopPhone = Setting::get('shop_phone', $whatsapp);
        $notice = Setting::get('shop_maintenance_notice', 'Katalog sedang sibuk. Silakan hubungi kami langsung via WhatsApp.');
        return response()->view('shop.maintenance', compact('notice', 'whatsapp', 'shopName', 'shopPhone'), 503);
    }

    /**
     * GET /shop — Halaman katalog produk publik (Hybrid SSR + File-Cached + Auto Circuit-Breaker)
     */
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->get('search', $request->get('q', ''))), 0, 80);
        $category = trim((string) $request->get('category', ''));
        $sort = (string) $request->get('sort', 'name_asc');

        $allowedSorts = ['name_asc', 'name_desc', 'price_asc', 'price_desc'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'name_asc';
        }

        $branchParam = (string) $request->get('branch', '');
        $modeParam = (string) $request->get('mode', '');
        $filterParam = strtolower(trim((string) $request->get('filter', '')));

        $cached = $this->getCachedShopCatalog();
        if (!$cached) {
            return $this->maintenanceResponse();
        }

        // Cocokkan kategori bila diakses via query string ?category=... agar canonical tetap bersih
        $matchedCat = null;
        if ($category !== '') {
            $catLower = strtolower($category);
            foreach ($cached['categoryItems'] ?? [] as $ci) {
                if (strtolower($ci['name']) === $catLower || strtolower($ci['slug']) === $catLower) {
                    $matchedCat = $ci;
                    break;
                }
            }
        }

        $hasNonCanonicalQuery = $search !== ''
            || $category !== ''
            || $filterParam !== ''
            || $request->has('sort')
            || $request->has('branch')
            || $request->has('mode');

        $canonicalUrl = ($matchedCat && $search === '' && $filterParam === '')
            ? url($matchedCat['url'])
            : url('/shop');

        $firstBannerImg = $cached['banners']->first(fn ($b) => !empty($b->image_path))?->image_path;
        $ogImage = $firstBannerImg ? url('/storage/' . ltrim($firstBannerImg, '/')) : asset('favicon.png');

        $seo = [
            'title' => 'Katalog Aneka Kurma, Makanan Timur Tengah & Oleh-Oleh Haji',
            'description' => 'Pusat Kurma Al Karim Cianjur menyediakan aneka kurma pilihan, makanan khas Timur Tengah, serta oleh-oleh haji & umroh. Cek ketersediaan cabang Cianjur & Ciranjang, pesan cepat via WhatsApp.',
            'canonical' => $canonicalUrl,
            'robots' => $hasNonCanonicalQuery ? 'noindex, follow' : 'index, follow',
            'og_type' => 'website',
            'og_image' => $ogImage,
        ];

        // 24 produk pertama dirender langsung via SSR agar Googlebot melihat seluruh link & data produk di HTML awal
        $ssrInitialProducts = array_slice($cached['catalogProducts'] ?? [], 0, 24);

        $initialState = [
            'q' => $search,
            'category' => $category,
            'sort' => $sort,
            'filter' => in_array($filterParam, ['promo', 'grosir'], true) ? $filterParam : '',
            'branch' => in_array($branchParam, ['cianjur', 'ciranjang'], true) ? $branchParam : '',
            'mode' => in_array($modeParam, ['takeaway', 'delivery'], true) ? $modeParam : '',
        ];

        return view('shop.index', array_merge($cached, compact(
            'search',
            'category',
            'sort',
            'initialState',
            'ssrInitialProducts',
            'seo'
        )));
    }

    /**
     * GET /shop/kategori/{slug} — Halaman kategori SSR SEO-friendly
     */
    public function category(Request $request, string $slug)
    {
        $cached = $this->getCachedShopCatalog();
        if (!$cached) {
            return $this->maintenanceResponse();
        }

        $targetSlug = strtolower(trim($slug));
        $activeCategoryItem = null;
        foreach ($cached['categoryItems'] ?? [] as $item) {
            if (strtolower($item['slug']) === $targetSlug) {
                $activeCategoryItem = $item;
                break;
            }
        }

        if (!$activeCategoryItem) {
            abort(404, 'Kategori tidak ditemukan.');
        }

        $catNameLower = strtolower($activeCategoryItem['name']);
        $categoryProducts = array_values(array_filter(
            $cached['catalogProducts'] ?? [],
            fn ($p) => strtolower((string) ($p['category'] ?? '')) === $catNameLower
        ));

        if (empty($categoryProducts)) {
            abort(404, 'Belum ada produk aktif pada kategori ini.');
        }

        $perPage = 24;
        $totalItems = count($categoryProducts);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $currentPage = max(1, min($totalPages, (int) $request->query('page', 1)));
        $pagedProducts = array_slice($categoryProducts, ($currentPage - 1) * $perPage, $perPage);

        $catLabel = $activeCategoryItem['label'];
        $baseCanonical = url('/shop/kategori/' . rawurlencode($activeCategoryItem['slug']));
        $canonicalUrl = $currentPage > 1 ? "{$baseCanonical}?page={$currentPage}" : $baseCanonical;

        $firstImg = null;
        foreach ($categoryProducts as $cp) {
            if (!empty($cp['image_url'])) {
                $firstImg = url($cp['image_url']);
                break;
            }
        }

        $seo = [
            'title' => "Kategori {$catLabel} — Aneka Produk Pilihan Cianjur",
            'description' => "Jelajahi koleksi {$catLabel} pilihan di Pusat Kurma Al Karim Cianjur. Aneka kurma pilihan, makanan khas Timur Tengah, serta oleh-oleh haji & umroh. Pesan langsung via WhatsApp.",
            'canonical' => $canonicalUrl,
            'robots' => ($request->has('q') || $request->has('search') || $request->has('sort')) ? 'noindex, follow' : 'index, follow',
            'og_type' => 'website',
            'og_image' => $firstImg ?: asset('favicon.png'),
        ];

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Katalog',
                    'item' => url('/shop'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $catLabel,
                    'item' => $baseCanonical,
                ],
            ],
        ];

        return view('shop.category', [
            'activeCategoryItem' => $activeCategoryItem,
            'categoryItems' => $cached['categoryItems'],
            'categoryProducts' => $categoryProducts,
            'pagedProducts' => $pagedProducts,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'whatsappNumber' => $cached['whatsappNumber'],
            'branches' => $cached['branches'],
            'seo' => $seo,
            'breadcrumbSchema' => $breadcrumbSchema,
        ]);
    }

    /**
     * GET /shop/product/{product} — Redirect 301 permanen dari URL numerik lama ke /shop/produk/{slug}
     */
    public function legacyProductRedirect(string $product)
    {
        $hasSlug = Product::hasSlugColumn();
        $found = ctype_digit($product)
            ? Product::find((int) $product)
            : ($hasSlug ? Product::where('slug', $product)->first() : null);

        if (!$found || !$found->isPublicCatalogEligible()) {
            abort(404, 'Produk tidak ditemukan atau tidak tersedia.');
        }

        $targetSlug = ($hasSlug && filled($found->slug)) ? $found->slug : (string) $found->id;
        return redirect()->route('shop.product.show', ['slug' => $targetSlug], 301);
    }

    /**
     * GET /shop/produk/{slug} — Halaman detail produk SSR SEO-friendly
     */
    public function show(string $slug)
    {
        $hasSlug = Product::hasSlugColumn();
        $product = null;

        if ($hasSlug) {
            $product = Product::where('slug', $slug)->first();
        }

        if (!$product && ctype_digit($slug)) {
            $byId = Product::find((int) $slug);
            if ($byId && $byId->isPublicCatalogEligible()) {
                if ($hasSlug && filled($byId->slug) && $byId->slug !== $slug) {
                    return redirect()->route('shop.product.show', ['slug' => $byId->slug], 301);
                }
                $product = $byId;
            }
        }

        if (!$product || !$product->isPublicCatalogEligible()) {
            abort(404, 'Produk tidak ditemukan atau tidak tersedia.');
        }

        // Hitung status ketersediaan umum dari cabang publik tanpa mengekspos angka stok pasti
        $branches = $this->resolvePublicBranches();
        $locationIds = collect($branches)->pluck('location_id')->filter()->values()->all();
        $totalQty = 0.0;
        if (!empty($locationIds)) {
            if ($product->is_bundle) {
                foreach ($locationIds as $locId) {
                    $totalQty += $product->getStockAtLocation((int) $locId);
                }
            } else {
                $totalQty = (float) ProductStock::where('product_id', $product->id)
                    ->whereIn('location_id', $locationIds)
                    ->sum('stock');
            }
        } else {
            $totalQty = $product->getTotalStock();
        }

        $stockStatus = $this->computeStockStatus($totalQty, (string) $product->price_unit);
        $isInStock = $stockStatus !== 'empty';
        $hasWholesale = !empty($product->price_tiers) && is_array($product->price_tiers) && count($product->price_tiers) > 0;

        // Promo otomatis publik (eceran)
        $promoService = app(\App\Services\PromoService::class);
        $activeAutoPromos = $promoService->getActiveAutoPromos('shop');
        $productPromo = $promoService->resolveProductPromo($product, $activeAutoPromos, false);

        // Slug kategori untuk breadcrumb
        $categorySlug = null;
        if (filled($product->category)) {
            $catMap = $this->resolveCategorySlugMap();
            $categorySlug = $catMap[strtolower(trim((string) $product->category))] ?? Str::slug((string) $product->category);
        }

        // Ambil produk terkait (kategori sama, lolos filter publik ketat), maksimal 4
        $relCols = ['id', 'sku', 'name', 'category', 'selling_price', 'price_unit', 'image_path', 'weight_grams'];
        if ($hasSlug) {
            $relCols[] = 'slug';
        }
        $relatedProducts = Product::publicCatalog()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get($relCols);

        // Nomor WhatsApp toko (sinkron dengan pengaturan database)
        $whatsappNumber = $this->normalizeWhatsappNumber(Setting::get('shop_whatsapp', '6281234567890'));

        // Ambil ulasan yang sudah disetujui (10 terbaru)
        $reviewsQuery = ProductReview::where('product_id', $product->id)->approved();
        $totalReviewsCount = (clone $reviewsQuery)->count();
        $rawAvgRating = (clone $reviewsQuery)->avg('rating');
        $avgRating = $rawAvgRating ? round((float) $rawAvgRating, 1) : null;

        $reviews = $reviewsQuery->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $canonicalSlug = ($hasSlug && filled($product->slug)) ? $product->slug : (string) $product->id;
        $canonicalUrl = url('/shop/produk/' . rawurlencode($canonicalSlug));
        $productTitle = Str::title((string) $product->name);
        $retailPrice = (int) $product->selling_price;
        $effectiveRetailPrice = (!empty($productPromo) && ($productPromo['promo_price'] ?? $retailPrice) < $retailPrice)
            ? (int) $productPromo['promo_price']
            : $retailPrice;

        $metaDesc = "Beli {$productTitle} di Pusat Kurma Al Karim Cianjur dengan harga Rp "
            . number_format($effectiveRetailPrice, 0, ',', '.')
            . "/{$product->price_unit}. "
            . ($isInStock ? 'Stok tersedia' : 'Hubungi admin untuk ketersediaan')
            . ', bisa ambil di cabang Cianjur/Ciranjang atau kirim via WhatsApp.';

        $absoluteImageUrl = $product->image_path
            ? url('/storage/' . ltrim((string) $product->image_path, '/'))
            : asset('favicon.png');

        $seo = [
            'title' => $productTitle,
            'description' => $metaDesc,
            'canonical' => $canonicalUrl,
            'robots' => 'index, follow',
            'og_type' => 'product',
            'og_image' => $absoluteImageUrl,
        ];

        // JSON-LD Schema Product (HANYA harga eceran & status stok umum InStock/OutOfStock — tanpa HPP/grosir/angka stok)
        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $productTitle,
            'description' => $metaDesc,
            'sku' => (string) ($product->sku ?: ('PK-' . $product->id)),
            'category' => (string) ($product->category ?: 'Aneka Kurma & Oleh-Oleh'),
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Pusat Kurma Al Karim',
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => $canonicalUrl,
                'priceCurrency' => 'IDR',
                'price' => $effectiveRetailPrice,
                'availability' => $isInStock
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'Pusat Kurma Al Karim',
                ],
            ],
        ];

        if ($product->image_path) {
            $productSchema['image'] = [$absoluteImageUrl];
        }

        if ($totalReviewsCount > 0 && $avgRating !== null) {
            $productSchema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $avgRating,
                'reviewCount' => $totalReviewsCount,
            ];
        }

        $breadcrumbItems = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Katalog',
                'item' => url('/shop'),
            ],
        ];
        if (filled($product->category) && $categorySlug) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => Str::title((string) $product->category),
                'item' => url('/shop/kategori/' . rawurlencode($categorySlug)),
            ];
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $productTitle,
                'item' => $canonicalUrl,
            ];
        } else {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $productTitle,
                'item' => $canonicalUrl,
            ];
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];

        return view('shop.show', compact(
            'product',
            'stockStatus',
            'isInStock',
            'hasWholesale',
            'productPromo',
            'categorySlug',
            'relatedProducts',
            'whatsappNumber',
            'reviews',
            'avgRating',
            'totalReviewsCount',
            'seo',
            'productSchema',
            'breadcrumbSchema'
        ));
    }

    /**
     * GET /shop/checkout — Halaman formulir alamat pengiriman
     */
    public function checkout()
    {
        $branches = $this->resolvePublicBranches();
        $whatsappNumber = $this->normalizeWhatsappNumber(Setting::get('shop_whatsapp', '6281234567890'));
        $freeGiftPromos = app(\App\Services\PromoService::class)->getActiveFreeGiftPromos('shop');

        return view('shop.checkout', compact('branches', 'whatsappNumber', 'freeGiftPromos'));
    }

    /**
     * POST /shop/promo/validate — Validasi kode kupon untuk /shop (stateless, terlindungi rate-limiter)
     */
    public function validateShopPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:60',
            'subtotal' => 'required|integer|min:0',
        ]);

        $result = app(\App\Services\PromoService::class)->validateCoupon(
            (string) $request->input('code'),
            (int) $request->input('subtotal'),
            'shop'
        );

        return response()->json($result, $result['valid'] ? 200 : 422);
    }

    /**
     * POST /shop/checkout — Simpan pesanan WhatsApp secara ringan ke tabel orders (tanpa payment gateway)
     */
    public function storeWhatsappOrder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:120',
            'phone' => 'required|string|min:9|max:25',
            'method' => 'required|in:pickup,delivery',
            'branch' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'promo_code' => 'nullable|string|max:60',
            'items' => 'required|array|min:1|max:50',
            'items.*.id' => 'required|integer',
            'items.*.qty' => 'required|numeric|min:1|max:100000',
            'gift_items' => 'nullable|array|max:20',
            'gift_items.*.id' => 'required|integer',
            'gift_items.*.qty' => 'required|numeric|min:1|max:100000',
            'gift_items.*.gift_promo_id' => 'required|integer',
        ]);

        $productIds = collect($validated['items'])->pluck('id')
            ->merge(collect($validated['gift_items'] ?? [])->pluck('id'))
            ->unique()->values()->all();
        $products = Product::whereIn('id', $productIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan atau tidak tersedia.',
            ], 422);
        }

        $branches = $this->resolvePublicBranches();
        $branchLabel = $branches[$validated['branch'] ?? '']['label'] ?? 'Semua Cabang';
        $promoService = app(\App\Services\PromoService::class);
        $activeAutoPromos = $promoService->getActiveAutoPromos('shop');

        $order = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $products, $branchLabel, $promoService, $activeAutoPromos) {
            $subtotal = 0;
            $autoPromoDiscount = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $row) {
                $product = $products->get((int) $row['id']);
                if (!$product) {
                    continue;
                }
                $qty = (float) $row['qty'];
                $unitPrice = (int) $product->selling_price;
                $lineTotal = (int) round($unitPrice * $qty);
                $subtotal += $lineTotal;

                $promoData = $promoService->resolveProductPromo($product, $activeAutoPromos, false);
                if ($promoData) {
                    $autoPromoDiscount += $promoService->calculateItemDiscount($promoData, $qty, $unitPrice);
                }

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $unitPrice,
                    'subtotal' => $lineTotal,
                ];
            }

            if (empty($orderItemsData)) {
                throw new \RuntimeException('Tidak ada item valid.');
            }

            // Validasi & tambahkan hadiah produk gratis (free_gift) jika memenuhi syarat minimal belanja
            $appliedGiftPromoIds = [];
            $rawGifts = collect($validated['gift_items'] ?? [])->map(fn ($g) => [
                'id' => (int) $g['id'],
                'qty' => (float) $g['qty'],
                'is_free_gift' => true,
                'gift_promo_id' => (int) $g['gift_promo_id'],
            ])->values()->all();

            if (!empty($rawGifts)) {
                try {
                    $appliedGiftPromoIds = $promoService->validateFreeGiftItems($rawGifts, $subtotal, 'shop');
                    foreach ($rawGifts as $gRow) {
                        $gProd = $products->get($gRow['id']);
                        if (!$gProd) {
                            continue;
                        }
                        $orderItemsData[] = [
                            'product_id' => $gProd->id,
                            'qty' => $gRow['qty'],
                            'price' => 0,
                            'subtotal' => 0,
                        ];
                    }
                } catch (\RuntimeException) {
                    // Jika hadiah tidak memenuhi syarat di server, abaikan hadiah tanpa memblokir pesanan customer
                    $appliedGiftPromoIds = [];
                }
            }

            $couponDiscount = 0;
            $appliedCouponCode = null;
            if (!empty($validated['promo_code'])) {
                $couponCheck = $promoService->validateCoupon(
                    (string) $validated['promo_code'],
                    max(0, $subtotal - $autoPromoDiscount),
                    'shop'
                );
                if ($couponCheck['valid']) {
                    $couponDiscount = (int) $couponCheck['discount'];
                    $appliedCouponCode = $couponCheck['code'];
                }
            }

            $totalDiscount = min($subtotal, $autoPromoDiscount + $couponDiscount);
            $discountCodeLabel = $appliedCouponCode ?? ($autoPromoDiscount > 0 ? 'AUTO-PROMO' : null);

            $shippingAddress = $validated['method'] === 'pickup'
                ? "Ambil di Toko ({$branchLabel})"
                : trim(($validated['address'] ?? '') . ', Kec. ' . ($validated['district'] ?? '') . ', ' . ($validated['city'] ?? ''));

            $order = \App\Models\Order::create([
                'order_code' => 'PK-ORD-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                'customer_name' => trim($validated['name']),
                'customer_phone' => trim($validated['phone']),
                'customer_email' => '-',
                'shipping_address' => $shippingAddress,
                'shipping_notes' => trim((string) ($validated['notes'] ?? '')),
                'destination_city_name' => $validated['method'] === 'pickup' ? $branchLabel : ($validated['city'] ?? null),
                'shipping_courier' => $validated['method'] === 'pickup' ? 'pickup' : 'whatsapp',
                'shipping_service_name' => $validated['method'] === 'pickup' ? "Ambil di {$branchLabel}" : 'Cek Ongkir via WhatsApp',
                'shipping_cost' => 0,
                'subtotal_amount' => $subtotal,
                'coupon_code' => $discountCodeLabel,
                'coupon_discount' => $totalDiscount,
                'payment_fee' => 0,
                'payment_channel' => 'whatsapp',
                'total_amount' => max(0, $subtotal - $totalDiscount),
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->orderItems()->create($itemData);
            }

            if ($appliedCouponCode) {
                $promoService->incrementUsageByCode($appliedCouponCode);
            }
            if (!empty($appliedGiftPromoIds)) {
                $promoService->incrementUsageByIds($appliedGiftPromoIds);
            }

            return $order;
        });

        return response()->json([
            'success' => true,
            'order_code' => $order->order_code,
        ]);
    }

    /**
     * GET /shop/hampers — Halaman Hampers Builder
     */
    public function hampers()
    {
        $version = PosCache::productsVersion();
        $data = Cache::store('file')->remember("shop_hampers_v2_{$version}", 3600, function () {
            $budgetService = app(\App\Services\BudgetPackageService::class);

            $products = Product::where('is_active', true)
                ->where('is_active_in_shop', true)
                ->where('is_bundle', false)
                ->where('selling_price', '>', 0)
                ->orderBy('category')
                ->orderBy('name')
                ->get();

            // Satukan stok gabungan semua cabang (konsisten dengan katalog /shop)
            $stockMap = ProductStock::whereIn('product_id', $products->pluck('id')->all())
                ->get(['product_id', 'stock'])
                ->groupBy('product_id')
                ->map(fn ($rows) => (float) $rows->sum('stock'));

            $products->transform(function ($p) use ($stockMap, $budgetService) {
                $p->display_stock = $stockMap->has($p->id)
                    ? (float) $stockMap[$p->id]
                    : max(0.0, (float) $p->getRawOriginal('stock'));
                $p->budget_family = $budgetService->detectProductFamily((string) $p->name, $p->category);
                return $p;
            });

            $categories = $products->pluck('category')->unique()->filter()->sort()->values();

            // Paket inspirasi yang ditandai Admin/Owner untuk tampil di /shop (0 profit/HPP!)
            $shopTemplates = $budgetService->listTemplates(null, null, false, true);

            return compact('products', 'categories', 'shopTemplates');
        });

        $whatsapp = Setting::get('shop_whatsapp', '6281234567890');
        $shopName = Setting::get('shop_name', 'Pusat Kurma Cianjur');

        return view('shop.hampers', array_merge($data, compact('whatsapp', 'shopName')));
    }

    /**
     * POST /shop/checkout — Simpan pesanan ke database & buat sesi pembayaran iPaymu
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'phone'                 => 'required|string|max:30',
            'email'                 => 'required|email|max:255',
            'address'               => 'required|string',
            'notes'                 => 'nullable|string|max:500',
            'items'                 => 'required|array|min:1',
            'items.*.id'            => 'required|exists:products,id',
            'items.*.qty'           => 'required|numeric|min:0.01',
            // Shipping fields — wajib jika fitur ongkir aktif
            'destination_city_id'   => 'required|integer|min:1',
            'destination_city_name' => 'required|string|max:100',
            'shipping_courier'      => 'required|string|in:jne,jnt,jntcargo,sicepat,pos,tiki,anteraja',
            'shipping_service'      => 'required|string|max:20',
            'shipping_service_name' => 'required|string|max:100',
            'shipping_cost'         => 'required|integer|min:0',
            'shipping_etd'          => 'nullable|string|max:50',
            'payment_channel'       => 'required|string|in:QRIS,VIRTUAL_ACCOUNT,EMONEY,RETAIL',
            'coupon_code'           => 'nullable|string|max:30',
            'referral_code'         => 'nullable|string|max:30',
        ]);

        $checkoutLockKey = 'shop_checkout_lock_' . md5($request->phone . '|' . json_encode($request->items) . '|' . $request->shipping_service);
        $checkoutLock = \Illuminate\Support\Facades\Cache::lock($checkoutLockKey, 5);
        if (!$checkoutLock->get()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pesanan Anda sedang diproses, mohon tunggu sebentar agar tidak terjadi pesanan ganda.',
            ], 429);
        }

        try {
            // Validate stock levels before placing the order (aggregated to handle duplicates)
            $onlineLocation = $this->getOnlineLocation();
            $aggregatedItems = [];
            foreach ($request->items as $cartItem) {
                $product = Product::find($cartItem['id']);
                if (!$product) {
                    throw new \Exception("Produk dengan ID {$cartItem['id']} tidak ditemukan.");
                }
                $pId = $product->id;
                if (!isset($aggregatedItems[$pId])) {
                    $aggregatedItems[$pId] = [
                        'product' => $product,
                        'qty' => 0.0,
                    ];
                }
                $aggregatedItems[$pId]['qty'] += floatval($cartItem['qty']);
            }

            foreach ($aggregatedItems as $agg) {
                $product = $agg['product'];
                $qtyRequested = $agg['qty'];
                
                $availableStock = $onlineLocation 
                    ? $product->getStockAtLocation($onlineLocation->id) 
                    : $product->getTotalStock();

                if ($availableStock < $qtyRequested) {
                    throw new \Exception('Stok produk "' . $product->name . '" tidak mencukupi! Tersedia: ' . $availableStock . ' ' . $product->price_unit . ', diminta: ' . $qtyRequested . ' ' . $product->price_unit);
                }
            }

            return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
                // 1. Re-validasi ongkir di server-side untuk mencegah manipulasi harga dari client
                $rajaOngkir = app(\App\Services\RajaOngkirService::class);
                if ($rajaOngkir->isConfigured()) {
                    $freeShippingIdsJson = \App\Models\Setting::get('free_shipping_product_ids', '[]');
                    $freeShippingIds     = json_decode($freeShippingIdsJson, true) ?: [];

                    $totalWeightGrams = 0;
                    foreach ($request->items as $cartItem) {
                        $product = Product::find($cartItem['id']);
                        if ($product) {
                            // Abaikan berat jika produk gratis ongkir
                            if (in_array($product->id, $freeShippingIds)) {
                                continue;
                            }
                            $qty = floatval($cartItem['qty']);
                            if ($product->price_unit === 'gram') {
                                $totalWeightGrams += $qty;
                            } else {
                                $extractedWeight = $this->extractWeightFromName($product->name);
                                if ($extractedWeight && $extractedWeight > 0) {
                                    $totalWeightGrams += $extractedWeight * $qty;
                                } elseif ($product->weight_grams > 0) {
                                    $totalWeightGrams += $product->weight_grams * $qty;
                                } else {
                                    $totalWeightGrams += 1000 * $qty;
                                }
                            }
                        }
                    }

                    if ($totalWeightGrams > 0) {
                        $serverCosts = $rajaOngkir->getCost(
                            (int) $request->destination_city_id,
                            (int) $totalWeightGrams,
                            $request->shipping_courier
                        );

                        // Cari layanan yang sesuai dan validasi harga
                        $matchedService = null;
                        foreach ($serverCosts as $c) {
                            if (strtoupper($c['service']) === strtoupper($request->shipping_service)) {
                                $matchedService = $c;
                                break;
                            }
                        }

                        if ($matchedService && abs($matchedService['cost'] - (int)$request->shipping_cost) > 5000) {
                            throw new \Exception("Biaya ongkir tidak valid. Silakan refresh dan pilih ulang ekspedisi.");
                        }
                    } else {
                        // Semua barang gratis ongkir -> ongkir harus 0
                        if ((int) $request->shipping_cost !== 0) {
                            throw new \Exception("Biaya ongkir untuk produk ini adalah Gratis Ongkir (Rp 0).");
                        }
                    }
                }

                // 2. Buat record Order utama
                $order = \App\Models\Order::create([
                    'order_code'           => \App\Models\Order::generateOrderCode(),
                    'customer_name'        => $request->name,
                    'customer_phone'       => $request->phone,
                    'customer_email'       => $request->email,
                    'shipping_address'     => $request->address,
                    'shipping_notes'       => $request->notes,
                    // Shipping data
                    'destination_city_id'   => $request->destination_city_id,
                    'destination_city_name' => $request->destination_city_name,
                    'shipping_courier'      => strtoupper($request->shipping_courier),
                    'shipping_service'      => strtoupper($request->shipping_service),
                    'shipping_service_name' => $request->shipping_service_name,
                    'shipping_cost'         => (int) $request->shipping_cost,
                    'shipping_etd'          => $request->shipping_etd,
                    // Totals sementara
                    'subtotal_amount'      => 0,
                    'total_amount'         => 0,
                    'payment_status'       => 'pending',
                ]);

                // 3. Simpan item pesanan & hitung subtotal di server-side (anti-manipulasi harga)
                $subtotalAmount = 0;
                foreach ($request->items as $cartItem) {
                    $product = Product::find($cartItem['id']);
                    if (!$product) {
                        throw new \Exception("Produk dengan ID {$cartItem['id']} tidak ditemukan.");
                    }

                    $qty = floatval($cartItem['qty']);
                    $price    = $product->getPriceForQuantity($qty);
                    $subtotal = $price * $qty;
                    $subtotalAmount += $subtotal;

                    \App\Models\OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'qty'        => $qty,
                        'price'      => $price,
                        'subtotal'   => $subtotal,
                    ]);
                }

                // 4. Update total = subtotal produk + ongkir - diskon + biaya transaksi DOKU (per channel)
                $shippingCost = (int) $request->shipping_cost;

                // ── Hitung diskon kupon ──
                $couponDiscount  = 0;
                $couponCodeUsed  = null;
                if (!empty($request->coupon_code)) {
                    $coupon = \App\Models\Coupon::where('code', strtoupper(trim($request->coupon_code)))->first();
                    if ($coupon && $coupon->isValid((int)$subtotalAmount)) {
                        $couponDiscount = $coupon->calculateDiscount((int)$subtotalAmount, $shippingCost);
                        $couponCodeUsed = $coupon->code;
                        // Increment used_count
                        $coupon->increment('used_count');
                    }
                }

                // ── Hitung diskon referral ──
                $referralDiscount  = 0;
                $referralCodeUsed  = null;
                if (!empty($request->referral_code)) {
                    $referral = \App\Models\ReferralCode::where('code', strtoupper(trim($request->referral_code)))->first();
                    if ($referral && $referral->isValid((int)$subtotalAmount)) {
                        $referralDiscount = $referral->calculateDiscount((int)$subtotalAmount);
                        $referralCodeUsed = $referral->code;
                        // Increment used_count
                        $referral->increment('used_count');
                    }
                }

                // ── Hitung biaya transaksi DOKU sesuai channel yang dipilih pembeli ──
                $feeEnabled     = \App\Models\Setting::get('payment_fee_enabled', '1');
                $channel        = $request->payment_channel; // QRIS | VIRTUAL_ACCOUNT | EMONEY | RETAIL
                $baseForFee     = $subtotalAmount + $shippingCost - $couponDiscount - $referralDiscount;
                $baseForFee     = max(0, $baseForFee);

                $paymentFee = 0;
                if ($feeEnabled === '1') {
                    $paymentFee = match ($channel) {
                        'QRIS'            => (int) ceil($baseForFee * 0.007),   // 0,7%
                        'VIRTUAL_ACCOUNT' => 4000,                               // Rp 4.000 flat
                        'EMONEY'          => (int) ceil($baseForFee * 0.015),   // 1,5%
                        'RETAIL'          => 5000,                               // Rp 5.000 flat
                        default           => (int) \App\Models\Setting::get('payment_fee_value', '4000'),
                    };
                }

                $totalAmount = $subtotalAmount + $shippingCost - $couponDiscount - $referralDiscount + $paymentFee;
                $totalAmount = max(1000, $totalAmount); // minimum Rp 1.000
                $order->update([
                    'subtotal_amount'   => (int) $subtotalAmount,
                    'coupon_code'       => $couponCodeUsed,
                    'coupon_discount'   => $couponDiscount,
                    'referral_code'     => $referralCodeUsed,
                    'referral_discount' => $referralDiscount,
                    'payment_fee'       => $paymentFee,
                    'payment_channel'   => $channel,
                    'total_amount'      => (int) $totalAmount,
                ]);

                // 5. Buat sesi pembayaran DOKU (jika diaktifkan)
                $paymentUrl = null;
                if (config('doku.enabled', true)) {
                    $dokuResult = \App\Services\DokuService::createPayment($order, $channel);

                    if (!$dokuResult) {
                        throw new \Exception("Gagal menghubungi layanan pembayaran DOKU. Silakan coba lagi.");
                    }

                    $paymentUrl = $dokuResult['url'];
                    // Simpan URL pembayaran di kolom snap_token (repurposed)
                    $order->update(['snap_token' => $paymentUrl]);
                }

                // Store order code in session so only this browser session can view the success page
                session(['last_order_code' => $order->order_code]);

                return ['order' => $order, 'payment_url' => $paymentUrl];
            });

            // Kirim notifikasi ke admin & owner di luar DB::transaction agar tidak menggagalkan transaksi
            try {
                $admins = \App\Models\User::whereIn('role', ['admin', 'owner'])->get();
                foreach ($admins as $admin) {
                    $admin->notify(new \App\Notifications\OrderNotification($result['order'], 'created'));
                }
            } catch (\Throwable $notifyErr) {
                \Illuminate\Support\Facades\Log::warning('Notifikasi order baru gagal dikirim: ' . $notifyErr->getMessage());
            }

            return response()->json([
                'status'      => 'success',
                'payment_url' => $result['payment_url'],
                'order_id'    => $result['order']->id,
                'order_code'  => $result['order']->order_code,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Shop checkout failed (rolled back): ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        } finally {
            $checkoutLock->release();
        }
    }

    /**
     * GET /shop/order/success/{order} — Halaman status sukses pesanan
     * Security: Only accessible from the browser session that placed the order.
     */
    public function orderSuccess(\App\Models\Order $order)
    {
        // Validate that this session owns the order — prevents order peeking by ID guessing
        $lastOrderCode = session('last_order_code');
        if (empty($lastOrderCode) || $lastOrderCode !== $order->order_code) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $order->load('orderItems.product');
        return view('shop.success', compact('order'));
    }

    /**
     * Ekstrak berat (gram) dari nama produk.
     */
    private function extractWeightFromName(string $name): ?int
    {
        $str = strtolower($name);
        
        // Cek pola: angka diikuti "kg"
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*kg/', $str, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (int) round(floatval($value) * 1000);
        }
        
        // Cek pola: angka diikuti "gr" atau "gram"
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*gr(?:am)?/', $str, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (int) round(floatval($value));
        }
        
        // Cek pola: angka diikuti "g" (standalone, not followed by letter)
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*g(?!\w)/', $str, $matches)) {
            $value = str_replace(',', '.', $matches[1]);
            return (int) round(floatval($value));
        }
        
        return null;
    }
}
