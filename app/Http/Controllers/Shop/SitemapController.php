<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\PosCache;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /**
     * GET /sitemap.xml — Sitemap XML dinamis berbasis File Cache (0 query DB saat cache hit).
     * Hanya menyertakan halaman publik /shop, kategori aktif, dan produk valid (selling_price > 0, non-internal).
     */
    public function index(): Response
    {
        $version = PosCache::productsVersion();
        $cacheKey = "shop_sitemap_xml_v1_{$version}";

        $xml = Cache::store('file')->remember($cacheKey, 21600, function () {
            $baseUrl = rtrim(url('/'), '/');
            $urls = [];

            $hasProductSlug = Product::hasSlugColumn();
            $selectCols = ['id', 'name', 'category', 'updated_at'];
            if ($hasProductSlug) {
                $selectCols[] = 'slug';
            }

            $products = Product::publicCatalog()
                ->orderByDesc('updated_at')
                ->get($selectCols);

            $latestUpdate = $products->first()?->updated_at ?? now();

            // 1. Halaman statis & utama publik /shop
            $urls[] = [
                'loc' => $baseUrl . '/shop',
                'lastmod' => $latestUpdate->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ];

            foreach ([
                ['/shop/hampers', 'weekly', '0.7'],
                ['/shop/pricelist', 'weekly', '0.7'],
                ['/shop/about', 'monthly', '0.5'],
            ] as [$path, $freq, $prio]) {
                $urls[] = [
                    'loc' => $baseUrl . $path,
                    'lastmod' => $latestUpdate->toAtomString(),
                    'changefreq' => $freq,
                    'priority' => $prio,
                ];
            }

            // 2. Halaman kategori aktif (yang memiliki minimal 1 produk publik valid)
            $catSlugMap = [];
            if (Schema::hasTable('categories') && Category::hasSlugColumn()) {
                $catSlugMap = Category::query()
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->get(['name', 'slug'])
                    ->mapWithKeys(fn ($c) => [strtolower(trim((string) $c->name)) => (string) $c->slug])
                    ->all();
            }

            $seenCategorySlugs = [];
            foreach ($products->groupBy(fn ($p) => trim((string) ($p->category ?? ''))) as $catName => $group) {
                if ($catName === '') {
                    continue;
                }
                $key = strtolower($catName);
                $catSlug = $catSlugMap[$key] ?? Str::slug($catName);
                if ($catSlug === '' || isset($seenCategorySlugs[$catSlug])) {
                    continue;
                }
                $seenCategorySlugs[$catSlug] = true;
                $catLastmod = $group->max('updated_at') ?? $latestUpdate;

                $urls[] = [
                    'loc' => $baseUrl . '/shop/kategori/' . rawurlencode($catSlug),
                    'lastmod' => $catLastmod instanceof \DateTimeInterface
                        ? $catLastmod->format(DATE_ATOM)
                        : now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            }

            // 3. Halaman detail produk publik valid
            foreach ($products as $product) {
                $identifier = ($hasProductSlug && filled($product->slug))
                    ? (string) $product->slug
                    : (string) $product->id;

                $urls[] = [
                    'loc' => $baseUrl . '/shop/produk/' . rawurlencode($identifier),
                    'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $item) {
                $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lines[] = '  <url>';
                $lines[] = "    <loc>{$loc}</loc>";
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
                $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
                $lines[] = "    <priority>{$item['priority']}</priority>";
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines) . "\n";
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
