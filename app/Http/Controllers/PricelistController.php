<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Setting;
use App\Models\StockLocation;
use App\Support\PosCache;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PricelistController extends Controller
{
    /**
     * Ambil daftar produk untuk pricelist dari File Cache (0 query DB saat cache hit).
     * Tidak pernah menyertakan cost_price / HPP atau reseller_price.
     *
     * @return array{products: array<int, array<string, mixed>>, categories: array<int, string>, updated_at: string}
     */
    private function getCachedCatalog(bool $shopOnly = false): array
    {
        $version = PosCache::productsVersion();
        $cacheKey = 'pricelist_catalog_v2_' . $version . '_' . ($shopOnly ? 'shop' : 'all');

        return Cache::store('file')->remember($cacheKey, 1800, function () use ($shopOnly) {
            $query = $shopOnly
                ? Product::publicCatalog()
                : Product::query()
                    ->where('is_active', true)
                    ->where('selling_price', '>', 0);

            $selectCols = [
                'id',
                'sku',
                'name',
                'category',
                'selling_price',
                'price_unit',
                'price_tiers',
                'image_path',
                'weight_grams',
                'stock',
                'is_bundle',
                'is_active_in_shop',
            ];
            $hasSlug = Product::hasSlugColumn();
            if ($hasSlug) {
                $selectCols[] = 'slug';
            }

            $rows = $query
                ->orderBy('category')
                ->orderBy('name')
                ->get($selectCols);

            $bundleRows = $rows->where('is_bundle', true);
            if ($bundleRows->isNotEmpty()) {
                $bundleRows->load('bundleItems');
            }

            $productIds = $rows->pluck('id')->all();
            if ($bundleRows->isNotEmpty()) {
                $compIds = $bundleRows->flatMap(fn ($b) => $b->bundleItems->pluck('product_id'))->all();
                $productIds = array_values(array_unique(array_merge($productIds, $compIds)));
            }

            // Untuk /shop/pricelist, sinkronkan ketersediaan stok dengan cabang publik /shop (Cianjur & Ciranjang)
            $publicLocIds = [];
            if ($shopOnly && Schema::hasTable('stock_locations')) {
                $locations = StockLocation::where('is_active', true)->get(['id', 'name']);
                $publicLocIds = $locations->filter(function ($loc) {
                    $name = strtolower((string) $loc->name);
                    return str_contains($name, 'cianjur') || str_contains($name, 'muka') || str_contains($name, 'ciranjang');
                })->pluck('id')->values()->all();
            }

            $stockByProductLoc = [];
            $stockMap = collect();

            if (!empty($productIds) && Schema::hasTable('product_stocks')) {
                if ($shopOnly && !empty($publicLocIds)) {
                    $psRows = ProductStock::whereIn('product_id', $productIds)
                        ->whereIn('location_id', $publicLocIds)
                        ->get(['product_id', 'location_id', 'stock']);

                    foreach ($psRows as $r) {
                        $stockByProductLoc["{$r->product_id}_{$r->location_id}"] = (float) $r->stock;
                        $stockMap[$r->product_id] = (float) ($stockMap[$r->product_id] ?? 0.0) + (float) $r->stock;
                    }
                } else {
                    $stockMap = ProductStock::whereIn('product_id', $productIds)
                        ->selectRaw('product_id, SUM(stock) as total_stock')
                        ->groupBy('product_id')
                        ->pluck('total_stock', 'product_id');
                }
            }

            $products = [];
            $categorySet = [];

            foreach ($rows as $p) {
                if ($shopOnly && !empty($publicLocIds)) {
                    if ($p->is_bundle) {
                        $rawStock = 0.0;
                        if ($p->bundleItems->isNotEmpty()) {
                            foreach ($publicLocIds as $locId) {
                                $virtual = $p->bundleItems->map(function ($bi) use ($stockByProductLoc, $locId) {
                                    $compQty = (float) ($stockByProductLoc["{$bi->product_id}_{$locId}"] ?? 0.0);
                                    return $bi->quantity > 0 ? floor($compQty / $bi->quantity) : 0.0;
                                })->min();
                                $rawStock += (float) $virtual;
                            }
                        }
                    } else {
                        $rawStock = (float) ($stockMap[$p->id] ?? 0.0);
                    }
                } else {
                    $rawStock = $stockMap->has($p->id)
                        ? (float) $stockMap[$p->id]
                        : (float) $p->getRawOriginal('stock');
                }

                $category = trim((string) ($p->category ?: 'Lainnya'));
                if ($category === '') {
                    $category = 'Lainnya';
                }
                $categorySet[$category] = true;

                $unit = strtolower(trim((string) ($p->price_unit ?: 'pcs')));
                $sellingPrice = (int) $p->selling_price;

                // Untuk produk per gram, tampilkan harga patokan 500g (dengan info 250g & 1kg)
                // konsisten dengan katalog /shop agar mudah dibaca customer.
                if ($unit === 'gram') {
                    $price250 = (int) round($sellingPrice * 250);
                    $price500 = (int) round($sellingPrice * 500);
                    $price1000 = (int) round($sellingPrice * 1000);
                    $displayPrice = $price500;
                    $displayUnit = '500g';
                    $gramBreakdown = [
                        'p250' => $price250,
                        'p500' => $price500,
                        'p1000' => $price1000,
                    ];
                } else {
                    $displayPrice = $sellingPrice;
                    $displayUnit = $unit;
                    $gramBreakdown = null;
                }

                $pSlug = ($hasSlug && filled($p->slug)) ? (string) $p->slug : (string) $p->id;
                $rowItem = [
                    'id' => (int) $p->id,
                    'slug' => $pSlug,
                    'detail_url' => '/shop/produk/' . rawurlencode($pSlug),
                    'sku' => (string) ($p->sku ?? ''),
                    'name' => (string) $p->name,
                    'category' => $category,
                    'selling_price' => $sellingPrice,
                    'price_unit' => $unit,
                    'display_price' => $displayPrice,
                    'display_unit' => $displayUnit,
                    'gram_breakdown' => $gramBreakdown,
                    'image_path' => $p->image_path ? (string) $p->image_path : null,
                    'weight_grams' => (int) ($p->weight_grams ?: 500),
                    'is_ready' => $rawStock > 0,
                    'is_active_in_shop' => (bool) $p->is_active_in_shop,
                ];
                if (!$shopOnly) {
                    $rowItem['price_tiers'] = is_array($p->price_tiers) ? $p->price_tiers : [];
                }
                $products[] = $rowItem;
            }

            $categories = array_keys($categorySet);
            sort($categories, SORT_NATURAL | SORT_FLAG_CASE);

            return [
                'products' => $products,
                'categories' => $categories,
                'updated_at' => now()->translatedFormat('d F Y'),
            ];
        });
    }

    /**
     * Kelompokkan daftar produk berdasarkan kategori untuk cetak PDF.
     *
     * @param array<int, array<string, mixed>> $products
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function groupByCategory(array $products): array
    {
        $grouped = [];
        foreach ($products as $p) {
            $cat = $p['category'] ?? 'Lainnya';
            $grouped[$cat][] = $p;
        }
        ksort($grouped, SORT_NATURAL | SORT_FLAG_CASE);
        return $grouped;
    }

    /**
     * GET /pricelist — Generator Pricelist untuk Admin, Kasir, & Owner.
     */
    public function adminIndex()
    {
        $catalog = $this->getCachedCatalog(false);
        $profile = Setting::shopProfile();
        $shopWhatsapp = (string) Setting::get('shop_whatsapp', $profile['phone'] ?? '');

        return view('admin.pricelist.index', [
            'products' => $catalog['products'],
            'categories' => $catalog['categories'],
            'updatedAt' => $catalog['updated_at'],
            'profile' => $profile,
            'shopWhatsapp' => $shopWhatsapp,
            'publicUrl' => route('shop.pricelist'),
        ]);
    }

    /**
     * POST /pricelist/pdf — Unduh PDF A4 Pricelist sesuai filter / pilihan manual Admin.
     */
    public function adminPdf(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:400',
            'show_stock' => 'nullable|boolean',
            'shop_only' => 'nullable|boolean',
            'ready_only' => 'nullable|boolean',
            'selected_ids' => 'nullable|string',
        ]);

        $catalog = $this->getCachedCatalog(false);
        $products = $catalog['products'];

        $selectedIdsRaw = trim((string) ($validated['selected_ids'] ?? ''));
        $selectedIds = [];
        if ($selectedIdsRaw !== '') {
            $selectedIds = array_values(array_filter(array_map('intval', explode(',', $selectedIdsRaw))));
        }

        if (!empty($selectedIds)) {
            $idLookup = array_flip($selectedIds);
            $products = array_values(array_filter($products, fn ($p) => isset($idLookup[$p['id']])));
        } else {
            if (!empty($validated['shop_only'])) {
                $products = array_values(array_filter($products, fn ($p) => !empty($p['is_active_in_shop'])));
            }
            if (!empty($validated['ready_only'])) {
                $products = array_values(array_filter($products, fn ($p) => !empty($p['is_ready'])));
            }
        }

        if (empty($products)) {
            return back()->with('error', 'Pilih minimal 1 produk untuk dicetak ke PDF Pricelist.');
        }

        $profile = Setting::shopProfile();
        $title = trim((string) ($validated['title'] ?? '')) ?: ('Daftar Harga ' . $profile['name']);
        $notes = trim((string) ($validated['notes'] ?? ''));
        $showStock = $request->has('show_stock') ? $request->boolean('show_stock') : true;

        $grouped = $this->groupByCategory($products);
        $totalProducts = count($products);

        @ini_set('memory_limit', '256M');
        @set_time_limit(120);

        $pdf = Pdf::loadView('pricelist.pdf', [
            'profile' => $profile,
            'title' => $title,
            'notes' => $notes,
            'showStock' => $showStock,
            'grouped' => $grouped,
            'totalProducts' => $totalProducts,
            'printedAt' => now()->translatedFormat('d F Y'),
            'publicUrl' => route('shop.pricelist'),
        ])->setPaper('a4', 'portrait');

        $filename = 'Pricelist_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * GET /shop/pricelist — Halaman Daftar Harga Publik untuk Customer.
     */
    public function shopIndex()
    {
        $catalog = $this->getCachedCatalog(true);
        $profile = Setting::shopProfile();
        $whatsapp = (string) Setting::get('shop_whatsapp', $profile['phone'] ?? '6282396572250');

        $seo = [
            'title' => 'Daftar Harga (Pricelist) Katalog /shop',
            'description' => 'Daftar harga resmi produk katalog /shop Pusat Kurma Al Karim Cianjur — aneka kurma pilihan, makanan khas Timur Tengah, serta oleh-oleh haji & umroh. Cek status ready dan unduh PDF A4.',
            'canonical' => url('/shop/pricelist'),
            'robots' => 'index, follow',
            'og_type' => 'website',
            'og_image' => asset('favicon.png'),
        ];

        return view('shop.pricelist', [
            'products' => $catalog['products'],
            'categories' => $catalog['categories'],
            'updatedAt' => $catalog['updated_at'],
            'profile' => $profile,
            'whatsapp' => $whatsapp,
            'seo' => $seo,
        ]);
    }

    /**
     * GET /shop/pricelist/pdf — Unduh PDF A4 Daftar Harga Publik (mendukung filter kategori/search/ready).
     */
    public function shopPdf(Request $request)
    {
        $catalog = $this->getCachedCatalog(true);
        $products = $catalog['products'];

        $category = trim((string) $request->query('category', ''));
        $search = mb_strtolower(trim((string) $request->query('search', '')));
        $readyOnly = $request->boolean('ready_only', false);

        if ($category !== '' && strtolower($category) !== 'all') {
            $products = array_values(array_filter(
                $products,
                fn ($p) => strcasecmp((string) $p['category'], $category) === 0
            ));
        }

        if ($readyOnly) {
            $products = array_values(array_filter($products, fn ($p) => !empty($p['is_ready'])));
        }

        if ($search !== '') {
            $products = array_values(array_filter(
                $products,
                fn ($p) => str_contains(mb_strtolower((string) $p['name']), $search)
                    || str_contains(mb_strtolower((string) $p['category']), $search)
                    || str_contains(mb_strtolower((string) $p['sku']), $search)
            ));
        }

        if (empty($products)) {
            return redirect()->route('shop.pricelist')
                ->with('error', 'Tidak ada produk yang cocok dengan filter untuk diunduh ke PDF.');
        }

        $profile = Setting::shopProfile();
        $title = 'Daftar Harga ' . $profile['name'];
        if ($category !== '' && strtolower($category) !== 'all') {
            $title .= ' — ' . $category;
        }

        $grouped = $this->groupByCategory($products);
        $totalProducts = count($products);

        @ini_set('memory_limit', '256M');
        @set_time_limit(120);

        $pdf = Pdf::loadView('pricelist.pdf', [
            'profile' => $profile,
            'title' => $title,
            'notes' => 'Harga dapat berubah sewaktu-waktu. Untuk pemesanan grosir/partai atau pengiriman luar kota, silakan hubungi WhatsApp kami.',
            'showStock' => true,
            'grouped' => $grouped,
            'totalProducts' => $totalProducts,
            'printedAt' => now()->translatedFormat('d F Y'),
            'publicUrl' => route('shop.pricelist'),
        ])->setPaper('a4', 'portrait');

        $filename = 'Daftar_Harga_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->stream($filename);
    }
}
