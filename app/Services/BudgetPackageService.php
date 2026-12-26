<?php

namespace App\Services;

use App\Models\BudgetPackageTemplate;
use App\Models\Member;
use App\Models\Product;
use App\Models\StockLocation;
use App\Models\TransactionItem;
use App\Support\PosCache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BudgetPackageService
{
    public const OCCASION_LABELS = [
        'umroh'    => 'Oleh-oleh Haji / Umroh',
        'hampers'  => 'Hampers / Hadiah Keluarga',
        'harian'   => 'Belanja Harian / Dapur',
        'ibadah'   => 'Oleh-oleh Ibadah & Wangi',
        'reseller' => 'Reseller / Grosir / Partai',
        'custom'   => 'Custom / Fokus Kategori',
    ];

    /**
     * Slot berurutan per tema: maksimal 1 produk per family agar paket koheren & tidak dobel jenis
     * (tidak akan ada 2-3 coklat sekaligus, 2 madu sekaligus, atau beras 25kg masuk ke hampers).
     */
    private const OCCASION_SLOTS = [
        'umroh'    => ['kurma', 'zamzam', 'kacang', 'kismis', 'coklat', 'madu', 'snack_arab'],
        'hampers'  => ['kurma', 'madu', 'kacang', 'zaitun', 'coklat', 'snack_arab', 'kismis', 'minuman_teh'],
        'harian'   => ['kurma', 'bahan_masakan', 'madu', 'zaitun', 'kacang', 'minuman_teh', 'snack_arab'],
        'ibadah'   => ['alat_solat', 'parfum', 'bukhur', 'ornamen'],
        'reseller' => ['kurma', 'kacang', 'kismis', 'coklat', 'madu', 'zaitun', 'snack_arab', 'bahan_masakan'],
        'custom'   => [],
    ];

    private const PREMIUM_KEYWORDS = [
        'ajwa', 'medjool', 'premium', 'madu', 'kashmir', 'alsifa', 'al shifa', 'yaman', 'sidr',
        'pistachio', 'almond', 'zaitun', 'extra virgin', 'import', 'belgium', 'dubai', 'truffle',
        'trufle', 'hampers', 'gift', 'jumbo', 'royal', 'vip', 'mumtaz', 'tangkai', 'ruthob',
    ];

    /**
     * Deteksi kelompok/family semantik produk berdasarkan NAMA terlebih dahulu, baru kategori.
     * Penting karena di katalog nyata beberapa produk coklat/zamzam/kacang tersimpan di kategori 'snack' atau 'kurma'.
     */
    public function detectProductFamily(string $name, ?string $category = null): string
    {
        $n = mb_strtolower(trim($name));
        $c = mb_strtolower(trim((string) $category));

        // 1. Kemasan / perlengkapan non-konsumsi (termasuk botol zam-zam kosong, paper bag, plastik klip)
        if (preg_match('/(paper\s*bag|plastik\s*klip|dus\s*oleh|box\s*hampers|toples\s*kosong|kantong\s*oleh|kemasan\s*polos|pita\s*hampers|botol\s*zam)/i', $n)) {
            return 'kemasan';
        }

        // 2. Perlengkapan bakar bukhur (arang / aluminium foil) — pisahkan agar tidak dianggap snack/hampers
        if (preg_match('/(\barang\b|alumunium\s*foil|aluminium\s*foil|mabkhara|bukhur|bakhoor|dupa)/i', $n)) {
            return 'bukhur';
        }

        // 3. Air Zam-zam
        if (preg_match('/(zam\s*-?\s*zam)/i', $n)) {
            return 'zamzam';
        }

        // 4. Alat solat (cek sebelum parfum karena ada 'Sejadah parfume')
        if (preg_match('/(sajadah|sejadah|sejarah\s*turkey|sarung|peci|kopiah|mukena|tasbih|iqro|alquran|al-quran)/i', $n)) {
            return 'alat_solat';
        }

        // 5. Ornamen / pecah belah
        if (preg_match('/(\bteko\b|gelas\s*cucing|cucing|\bpisin\b|\bpiring\b|cangkir|mangkok|mainan\s*unta|unta\s*import|pajangan|nampan\s*arab)/i', $n)) {
            return 'ornamen';
        }

        // 6. Bahan masakan (cek sebelum kacang/kurma karena ada 'Beras dawat' di kategori kurma & 'Kacang merah')
        if (preg_match('/(\bberas\b|basmati|dawat|abukhas|kebuli|briyani|biryani|bumbu|rempah|kacang\s*merah|kacang\s*hijau|minyak\s*samin|tepung|kaldu|saos|saus|kecap|india\s*gate)/i', $n)) {
            return 'bahan_masakan';
        }

        // 7. Kosmetik & perawatan
        if (preg_match('/(vaseline|pacar|pacat|henna|celak|siwak|sabun|lipstik|lotion|cream\s*wajah|minyak\s*rambut)/i', $n)) {
            return 'kosmetik';
        }

        // 8. Parfum
        if (preg_match('/(parfum|minyak\s*wangi|misk|attar|al\s*rehab|oud\s*oil)/i', $n)) {
            return 'parfum';
        }

        // 9. Coklat (cek sebelum kacang/kurma/snack karena banyak coklat bertitel 'Coklat almond', 'Coklat rabat', 'Coklat trafline', 'Krikil pouch')
        if (preg_match('/(cokl+a+t|cokel+a+t|choco|truf+le|trafline|krikil|kerikil|\broka\b|evelyn|enon\s*almond|ailisha|barly|melisha|cadbury|ferrero|kadayif|ulker|nutella|delfi|silverqueen)/i', $n)) {
            return 'coklat';
        }

        // 10. Kurma (cek sebelum madu karena ada 'Kurma madu')
        if (preg_match('/(kurma|sukari|sukkari|ajwa|medjool|khalas|ruthob|shoidi|tunisia|safawi|barhi|deglet|mabroom|mesir|sayer|lulu|naghal)/i', $n)) {
            return 'kurma';
        }

        // 11. Kismis & buah kering
        if (preg_match('/(kismis|raisin|manisan|manisah|plum|aprikot|apricot|buah\s*tin|tin\s*kering)/i', $n)) {
            return 'kismis';
        }

        // 12. Kacang-kacangan cemilan
        if (preg_match('/(kacang|pistachio|almond|mede|mete|walnut|kenari|kuaci|hazelnut|macadamia|crispy\s*nuts)/i', $n)) {
            return 'kacang';
        }

        // 13. Madu
        if (preg_match('/(\bmadu\b|honey|alsifa|al\s*shifa|kashmir|fakheera)/i', $n)) {
            return 'madu';
        }

        // 14. Zaitun
        if (preg_match('/(zaitun|olive|extra\s*virgin|pomace|delyssa|le\s*riche|figaro|fragata|coopoliva)/i', $n)) {
            return 'zaitun';
        }

        // 15. Minuman / Teh / Kopi Arab
        if (preg_match('/(\bteh\b|\btea\b|\bkopi\b|coffee|susu\s*unta|jahe|sirup|minuman)/i', $n)) {
            return 'minuman_teh';
        }

        // 16. Snack Arab (non-coklat, non-kacang, non-kismis)
        if (preg_match('/(maamoul|mamoul|jelly|candy|permen|biskuit|wafer|kue|keripik)/i', $n)) {
            return 'snack_arab';
        }

        // Fallback ke kategori DB
        return match ($c) {
            'kurma'         => 'kurma',
            'coklat'        => 'coklat',
            'kacang'        => 'kacang',
            'madu'          => 'madu',
            'zaitun'        => 'zaitun',
            'snack'         => 'snack_arab',
            'bahan masakan' => 'bahan_masakan',
            'alat solat'    => 'alat_solat',
            'bukhur'        => 'bukhur',
            'parfum'        => 'parfum',
            'kosmetik'      => 'kosmetik',
            'ornamen'       => 'ornamen',
            default         => 'lainnya',
        };
    }

    /**
     * Ambil daftar produk aktif siap jual untuk UI Simulasi Paket Budget.
     */
    public function getCatalogForPlanner(bool $includeProfitFields = false): array
    {
        $products = Product::where('is_active', true)
            ->where('selling_price', '>', 0)
            ->with(['productStocks', 'bundleItems.product.productStocks'])
            ->orderBy('name')
            ->get();

        $activeLocations = StockLocation::where('is_active', true)->orderBy('name')->get();
        $locationIds = $activeLocations->pluck('id')->all();

        return $products->map(function (Product $p) use ($locationIds, $includeProfitFields) {
            $stocksByLoc = [];
            $totalStock = 0.0;

            if ($p->is_bundle) {
                foreach ($locationIds as $locId) {
                    $s = (float) $p->getStockAtLocation($locId);
                    $stocksByLoc[$locId] = $s;
                    $totalStock += $s;
                }
            } else {
                $stockMap = $p->productStocks->keyBy('location_id');
                $hasRecords = $stockMap->isNotEmpty();
                foreach ($locationIds as $locId) {
                    $s = $hasRecords
                        ? (float) ($stockMap->get($locId)?->stock ?? 0.0)
                        : 0.0;
                    $stocksByLoc[$locId] = $s;
                    $totalStock += $s;
                }
                if (!$hasRecords) {
                    $totalStock = max(0.0, (float) $p->getRawOriginal('stock'));
                    if (!empty($locationIds)) {
                        $stocksByLoc[$locationIds[0]] = $totalStock;
                    }
                }
            }

            $unit = strtolower(trim((string) ($p->price_unit ?: 'pcs')));
            $row = [
                'id'             => (int) $p->id,
                'sku'            => (string) ($p->sku ?? ''),
                'name'           => (string) $p->name,
                'category'       => (string) ($p->category ?? 'Umum'),
                'family'         => $this->detectProductFamily((string) $p->name, $p->category),
                'price_unit'     => $unit,
                'step'           => $this->stepForUnit($unit),
                'selling_price'  => (int) $p->selling_price,
                'reseller_price' => $p->reseller_price !== null && (int) $p->reseller_price > 0 ? (int) $p->reseller_price : null,
                'price_tiers'    => is_array($p->price_tiers) ? $p->price_tiers : [],
                'total_stock'    => round($totalStock, 2),
                'stocks_by_loc'  => $stocksByLoc,
                'image_path'     => $p->image_path ? ('/storage/' . ltrim($p->image_path, '/')) : null,
                'is_bundle'      => (bool) $p->is_bundle,
            ];

            if ($includeProfitFields) {
                $row['cost_price'] = (int) $p->cost_price;
            }

            return $row;
        })->values()->all();
    }

    /**
     * Generate 3 contoh kombinasi paket (atau 1 strategi tertentu saat Acak Ulang).
     */
    public function generateOptions(array $params, bool $includeProfitFields = false): array
    {
        $budget = max(10000, (int) ($params['budget'] ?? 500000));
        $packageCount = max(1, min(500, (int) ($params['package_count'] ?? 1)));
        $occasion = (string) ($params['occasion'] ?? 'umroh');
        if (!array_key_exists($occasion, self::OCCASION_LABELS)) {
            $occasion = 'umroh';
        }
        $priceMode = ($params['price_mode'] ?? 'retail') === 'reseller' ? 'reseller' : 'retail';
        $locationId = !empty($params['location_id']) ? (int) $params['location_id'] : null;
        $onlyInStock = array_key_exists('only_in_stock', $params) ? (bool) $params['only_in_stock'] : true;
        $allowTolerance = (bool) ($params['allow_tolerance'] ?? false);
        $includeCategories = array_values(array_filter(array_map('trim', (array) ($params['include_categories'] ?? []))));
        $excludeCategories = array_values(array_filter(array_map('trim', (array) ($params['exclude_categories'] ?? []))));
        $seed = max(0, (int) ($params['seed'] ?? 0));
        $onlyStrategy = isset($params['strategy']) && in_array($params['strategy'], ['balanced', 'premium', 'value'], true)
            ? $params['strategy']
            : null;
        $shopOnly = (bool) ($params['shop_only'] ?? false);

        $perPackageBudget = (int) floor($budget / $packageCount);
        $maxPerPackage = $allowTolerance
            ? (int) round($perPackageBudget * 1.05)
            : $perPackageBudget;

        // Jika user secara eksplisit hanya memilih 1 kategori di filter (misal "Khusus Coklat" atau "Khusus Kurma"),
        // izinkan multi-varian dalam 1 family tersebut tanpa mencampurnya dengan kategori lain.
        $singleCategoryFocus = count($includeCategories) === 1;

        $candidates = $this->loadCandidates(
            $locationId,
            $onlyInStock,
            $packageCount,
            $priceMode,
            $occasion,
            $includeCategories,
            $excludeCategories,
            $shopOnly,
            $singleCategoryFocus
        );

        $strategies = $onlyStrategy
            ? [$onlyStrategy]
            : ['balanced', 'premium', 'value'];

        $options = [];
        $usedAcrossOptions = [];

        foreach ($strategies as $idx => $strategy) {
            $opt = $this->buildSingleOption(
                $strategy,
                $occasion,
                $candidates,
                $budget,
                $perPackageBudget,
                $maxPerPackage,
                $packageCount,
                $priceMode,
                $onlyInStock,
                $seed + ($idx * 17),
                $includeProfitFields,
                $singleCategoryFocus,
                $usedAcrossOptions
            );
            $options[] = $opt;

            // Catat product_id yg sudah dipakai di opsi sebelumnya agar Opsi A, B, C terasa lebih beragam
            foreach (($opt['items'] ?? []) as $it) {
                $usedAcrossOptions[(int) $it['product_id']] = ($usedAcrossOptions[(int) $it['product_id']] ?? 0) + 1;
            }
        }

        return [
            'budget'             => $budget,
            'package_count'      => $packageCount,
            'per_package_budget' => $perPackageBudget,
            'occasion'           => $occasion,
            'occasion_label'     => self::OCCASION_LABELS[$occasion],
            'price_mode'         => $priceMode,
            'location_id'        => $locationId,
            'only_in_stock'      => $onlyInStock,
            'allow_tolerance'    => $allowTolerance,
            'candidates_count'   => $candidates->count(),
            'options'            => $options,
        ];
    }

    /**
     * Step pembelian realistis per satuan (produk curah gram tidak pernah dibeli 1 gram).
     */
    public function stepForUnit(string $unit): int
    {
        return strtolower(trim($unit)) === 'gram' ? 250 : 1;
    }

    /**
     * Hitung step berikutnya yang wajar (untuk gram: 250g -> 500g -> 1000g -> 1500g -> 2000g, bukan 750g/1250g).
     */
    private function nextNiceQty(int $currentQty, string $unit, int $baseStep): int
    {
        if (strtolower($unit) === 'gram') {
            $ladder = [250, 500, 1000, 1500, 2000, 2500, 3000, 4000, 5000];
            foreach ($ladder as $val) {
                if ($val > $currentQty) {
                    return $val;
                }
            }
            return $currentQty + 1000;
        }
        return $currentQty + $baseStep;
    }

    /**
     * Ambil skor popularitas produk dari riwayat transaksi 90 hari terakhir (di-cache 6 jam).
     */
    private function getBestSellerScores(): array
    {
        $version = PosCache::productsVersion();
        $cacheKey = "budget_bestseller_scores_v{$version}";

        return Cache::store('file')->remember($cacheKey, 21600, function () {
            try {
                $rows = TransactionItem::query()
                    ->select('product_id', DB::raw('COUNT(*) as tx_count'))
                    ->whereNotNull('product_id')
                    ->where('created_at', '>=', now()->subDays(90))
                    ->groupBy('product_id')
                    ->orderByDesc('tx_count')
                    ->limit(150)
                    ->pluck('tx_count', 'product_id')
                    ->all();

                if (empty($rows)) {
                    return [];
                }

                $max = max($rows);
                if ($max <= 0) {
                    return [];
                }

                $normalized = [];
                foreach ($rows as $pid => $cnt) {
                    $normalized[(int) $pid] = round(($cnt / $max) * 100, 2);
                }

                return $normalized;
            } catch (\Throwable) {
                return [];
            }
        });
    }

    /**
     * Muat kandidat produk aktif yang lolos filter cabang, stok, tema, & kategori.
     */
    private function loadCandidates(
        ?int $locationId,
        bool $onlyInStock,
        int $packageCount,
        string $priceMode,
        string $occasion,
        array $includeCategories,
        array $excludeCategories,
        bool $shopOnly,
        bool $singleCategoryFocus
    ): Collection {
        $query = Product::where('is_active', true)
            ->where('selling_price', '>', 0)
            ->with(['productStocks', 'bundleItems.product.productStocks']);

        if ($shopOnly) {
            $query->where('is_active_in_shop', true);
        }

        $products = $query->get();
        $bestSellerScores = $this->getBestSellerScores();
        $includeLower = array_map('mb_strtolower', $includeCategories);
        $excludeLower = array_map('mb_strtolower', $excludeCategories);
        $allowedFamilies = self::OCCASION_SLOTS[$occasion] ?? [];

        // Jika user pilih 1 kategori (misal 'coklat' atau 'kurma'), pastikan family produk juga sesuai
        // sehingga produk salah kategori di DB (mis. 'Beras dawat' atau 'Teko 1L' di kategori kurma) ikut tersaring!
        $singleFocusFamily = null;
        if ($singleCategoryFocus && !empty($includeLower)) {
            $cat = $includeLower[0];
            $singleFocusFamily = match ($cat) {
                'kurma'         => 'kurma',
                'coklat'        => 'coklat',
                'kacang'        => 'kacang',
                'madu'          => 'madu',
                'zaitun'        => 'zaitun',
                'bahan masakan' => 'bahan_masakan',
                'alat solat'    => 'alat_solat',
                'bukhur'        => 'bukhur',
                'parfum'        => 'parfum',
                'kosmetik'      => 'kosmetik',
                'ornamen'       => 'ornamen',
                default         => null,
            };
        }

        return $products->map(function (Product $p) use (
            $locationId,
            $packageCount,
            $priceMode,
            $bestSellerScores
        ) {
            $unit = strtolower(trim((string) ($p->price_unit ?: 'pcs')));
            $step = $this->stepForUnit($unit);
            $family = $this->detectProductFamily((string) $p->name, $p->category);

            $availableStock = $locationId !== null
                ? (float) $p->getStockAtLocation($locationId)
                : (float) $p->stock;
            $availableStock = max(0.0, round($availableStock, 2));

            // Untuk produk gram, minimal awal 500g jika budget cukup & stok ada, fallback 250g
            $sampleTotalQty = $step * $packageCount;
            $priceInfo = $this->resolvePrice($p, $sampleTotalQty, $priceMode);
            $stepPrice = (int) round($priceInfo['unit_price'] * $step);

            $haystack = mb_strtolower($p->name . ' ' . ($p->category ?? '') . ' ' . $unit);
            $premiumScore = 0.0;
            foreach (self::PREMIUM_KEYWORDS as $kw) {
                if (str_contains($haystack, $kw)) {
                    $premiumScore += 22.0;
                }
            }

            // Deteksi apakah barang curah / satuan receh / dus besar
            $isBulkSack = (bool) preg_match('/\b(10\s*kg|15\s*kg|20\s*kg|25\s*kg|50\s*kg|karung)\b/i', $p->name);
            $isMicroUnit = $stepPrice < 10000 && $unit !== 'gram';
            $isDus = $unit === 'dus' || str_contains($haystack, '1 dus');
            $isEcerGram = $unit === 'gram';
            $isArangOrFoil = (bool) preg_match('/(\barang\b|alumunium\s*foil|aluminium\s*foil)/i', $p->name);

            $bestScore = (float) ($bestSellerScores[(int) $p->id] ?? 0.0);
            $marginPct = $priceInfo['unit_price'] > 0
                ? (($priceInfo['unit_price'] - (int) $p->cost_price) / $priceInfo['unit_price']) * 100
                : 0.0;

            return [
                'product'           => $p,
                'id'                => (int) $p->id,
                'sku'               => (string) ($p->sku ?? ''),
                'name'              => (string) $p->name,
                'category'          => (string) ($p->category ?? 'Umum'),
                'category_lower'    => mb_strtolower(trim((string) ($p->category ?? 'Umum'))),
                'family'            => $family,
                'price_unit'        => $unit,
                'step'              => $step,
                'step_price'        => $stepPrice,
                'unit_price'        => (int) $priceInfo['unit_price'],
                'pricing_mode'      => $priceInfo['pricing_mode'],
                'cost_price'        => (int) $p->cost_price,
                'available_stock'   => $availableStock,
                'max_qty_per_pkg'   => $packageCount > 0 ? (int) floor($availableStock / $packageCount) : 0,
                'best_score'        => $bestScore,
                'premium_score'     => $premiumScore,
                'margin_pct'        => $marginPct,
                'is_bulk_sack'      => $isBulkSack,
                'is_micro_unit'     => $isMicroUnit,
                'is_dus'            => $isDus,
                'is_ecer_gram'      => $isEcerGram,
                'is_arang_or_foil'  => $isArangOrFoil,
                'has_reseller'      => $p->reseller_price !== null && (int) $p->reseller_price > 0,
                'has_tiers'         => !empty($p->price_tiers),
                'image_path'        => $p->image_path ? ('/storage/' . ltrim($p->image_path, '/')) : null,
            ];
        })->filter(function (array $c) use (
            $onlyInStock,
            $includeLower,
            $excludeLower,
            $allowedFamilies,
            $occasion,
            $singleFocusFamily
        ) {
            if ($c['step_price'] <= 0) {
                return false;
            }
            if ($onlyInStock && $c['max_qty_per_pkg'] < $c['step']) {
                return false;
            }

            // Saring kemasan kosong (plastik klip, paper bag) dan arang/foil dari auto-racik
            if ($c['family'] === 'kemasan' || $c['is_arang_or_foil']) {
                return false;
            }

            // Jika user set filter kategori manual
            if (!empty($includeLower)) {
                if ($singleFocusFamily !== null) {
                    // Fokus 1 kategori: cocokkan berdasarkan family semantik agar tidak bocor barang salah kategori DB
                    if ($c['family'] !== $singleFocusFamily) {
                        return false;
                    }
                } elseif (!in_array($c['category_lower'], $includeLower, true)) {
                    return false;
                }
            } elseif (!empty($allowedFamilies)) {
                // Tanpa filter kategori manual: wajib sesuai whitelist family dari tema!
                if (!in_array($c['family'], $allowedFamilies, true)) {
                    return false;
                }
            }

            if (!empty($excludeLower) && in_array($c['category_lower'], $excludeLower, true)) {
                return false;
            }

            // Saring beras karungan 25kg pada tema retail/harian/hampers/umroh
            if ($c['is_bulk_sack'] && $occasion !== 'reseller') {
                return false;
            }

            return true;
        })->values();
    }

    /**
     * Resolve harga satuan produk sesuai mode retail/tier atau reseller.
     */
    private function resolvePrice(Product $product, float $totalQty, string $priceMode): array
    {
        $memberTier = $priceMode === 'reseller' ? Member::TIER_RESELLER : null;
        return $product->resolveUnitPrice($totalQty, $memberTier);
    }

    /**
     * Bangun 1 opsi paket yang koheren: 1 produk per family (tidak dobel coklat/madu/kacang/kurma),
     * proporsional terhadap budget, dan berat gram selalu rapi.
     */
    private function buildSingleOption(
        string $strategy,
        string $occasion,
        Collection $candidates,
        int $budget,
        int $perPackageBudget,
        int $maxPerPackage,
        int $packageCount,
        string $priceMode,
        bool $onlyInStock,
        int $seed,
        bool $includeProfitFields,
        bool $singleCategoryFocus,
        array $usedAcrossOptions = []
    ): array {
        $meta = match ($strategy) {
            'premium' => [
                'code'     => 'B',
                'strategy' => 'premium',
                'title'    => 'Opsi B — Paket Premium / Eksklusif',
                'badge'    => 'Eksklusif',
                'subtitle' => 'Pilihan produk unggulan & kemasan berkelas tanpa duplikat jenis.',
            ],
            'value' => [
                'code'     => 'C',
                'strategy' => 'value',
                'title'    => 'Opsi C — Paket Hemat / Porsi Banyak',
                'badge'    => 'Porsi Maksimal',
                'subtitle' => 'Komposisi hemat dengan jumlah porsi lebih banyak, cocok untuk dibagi.',
            ],
            default => [
                'code'     => 'A',
                'strategy' => 'balanced',
                'title'    => 'Opsi A — Paket Favorit / Seimbang',
                'badge'    => 'Paling Disarankan',
                'subtitle' => 'Kombinasi lengkap produk favorit (1 item per jenis, tidak dobel).',
            ],
        };

        // Untuk budget sedang/besar (> Rp150rb/paket), singkirkan item receh < Rp10rb agar tidak aneh
        $fitting = $candidates->filter(function (array $c) use ($maxPerPackage, $perPackageBudget) {
            if ($c['step_price'] > $maxPerPackage) {
                return false;
            }
            if ($perPackageBudget >= 150000 && $c['is_micro_unit']) {
                return false;
            }
            return true;
        })->values();

        if ($fitting->isEmpty()) {
            // Fallback tanpa filter micro_unit
            $fitting = $candidates->filter(fn (array $c) => $c['step_price'] <= $maxPerPackage)->values();
        }

        if ($fitting->isEmpty()) {
            return array_merge($meta, [
                'items'               => [],
                'total_per_package'   => 0,
                'total_all'           => 0,
                'remaining_budget'    => $budget,
                'utilization_pct'     => 0.0,
                'total_units_per_pkg' => 0,
                'warning'             => 'Tidak ada produk aktif/ready yang cocok untuk tema & budget Rp ' . number_format($perPackageBudget, 0, ',', '.') . '/paket. Coba naikkan budget, ubah tema, atau kurangi jumlah paket.',
            ], $includeProfitFields ? [
                'total_cost'        => 0,
                'estimated_profit'  => 0,
                'profit_margin_pct' => 0.0,
            ] : []);
        }

        // Batas maksimal harga 1 item awal agar 1 barang (mis. 1 dus coklat Rp420rb) tidak mendominasi seluruh paket
        $maxSingleSeedPrice = $singleCategoryFocus
            ? (int) round($maxPerPackage * 0.65)
            : ($occasion === 'reseller'
                ? (int) round($maxPerPackage * 0.45)
                : (int) round($maxPerPackage * 0.36));

        $maxPrice = max(1, (int) $fitting->max('step_price'));
        $minPrice = max(1, (int) $fitting->min('step_price'));

        $ranked = $fitting->map(function (array $c) use (
            $strategy,
            $occasion,
            $maxPrice,
            $minPrice,
            $seed,
            $maxSingleSeedPrice,
            $usedAcrossOptions
        ) {
            $priceNorm = ($maxPrice > $minPrice)
                ? (($c['step_price'] - $minPrice) / ($maxPrice - $minPrice)) * 100.0
                : 50.0;

            $jitter = $seed > 0
                ? (((crc32($strategy . ':' . $seed . ':' . $c['id']) % 1000) / 1000.0) * 45.0)
                : 0.0;

            // Penalti jika produk sudah muncul di opsi sebelumnya agar Opsi A, B, C benar-benar beda produk
            $reusePenalty = ($usedAcrossOptions[$c['id']] ?? 0) * -42.0;

            // Untuk hampers/umroh: lebih disukai kemasan pack/pcs daripada curah ecer gram atau dus besar
            $formatBonus = 0.0;
            if (in_array($occasion, ['hampers', 'umroh'], true)) {
                if (!$c['is_ecer_gram'] && !$c['is_dus']) {
                    $formatBonus += 18.0;
                } elseif ($c['is_dus'] && $c['family'] !== 'kurma' && $c['family'] !== 'zamzam') {
                    $formatBonus -= 28.0; // Jangan masukkan 1 dus coklat ke hampers/umroh!
                }
            } elseif ($occasion === 'reseller') {
                if ($c['is_dus'] || $c['has_reseller'] || $c['has_tiers']) {
                    $formatBonus += 26.0;
                }
            }

            // Penalti jika 1 unit terlalu besar dibanding porsi ideal paket
            $oversizePenalty = $c['step_price'] > $maxSingleSeedPrice ? -35.0 : 0.0;

            if ($strategy === 'premium') {
                $score = ($c['premium_score'] * 1.5) + ($priceNorm * 0.65) + ($c['best_score'] * 0.35) + $formatBonus + $oversizePenalty + $reusePenalty + $jitter;
            } elseif ($strategy === 'value') {
                $affordability = 100.0 - $priceNorm;
                $score = ($affordability * 1.05) + ($c['best_score'] * 0.5) + $formatBonus + $oversizePenalty + $reusePenalty + $jitter;
            } else {
                $midRangeBonus = 100.0 - abs(45.0 - $priceNorm);
                $score = ($c['best_score'] * 1.2) + ($midRangeBonus * 0.5) + (max(0, $c['margin_pct']) * 0.25) + $formatBonus + $oversizePenalty + $reusePenalty + $jitter;
            }

            $c['rank_score'] = $score;
            return $c;
        })->sortByDesc('rank_score')->values();

        // Tentukan jumlah slot item yang ideal per ukuran budget
        $targetSlots = $perPackageBudget >= 800000
            ? ($strategy === 'premium' ? 5 : 6)
            : ($perPackageBudget >= 350000
                ? ($strategy === 'premium' ? 4 : 5)
                : ($perPackageBudget >= 150000 ? 4 : 3));

        $selected = []; // [product_id => ['cand' => array, 'qty' => int]]
        $usedFamilies = [];
        $spentPerPkg = 0;

        $initialQtyFor = function (array $cand) use ($perPackageBudget, $onlyInStock): int {
            if ($cand['price_unit'] === 'gram') {
                // Mulai dari 500g jika budget cukup besar & stok mencukupi, agar lebih wajar dari 250g
                if ($perPackageBudget >= 250000 && (!$onlyInStock || $cand['max_qty_per_pkg'] >= 500)) {
                    return 500;
                }
                return 250;
            }
            return $cand['step'];
        };

        $lineCostPerPkg = function (array $cand, int $qtyPerPkg) use ($packageCount, $priceMode): int {
            $unitPrice = $this->resolvePrice($cand['product'], $qtyPerPkg * $packageCount, $priceMode)['unit_price'];
            return (int) round($unitPrice * $qtyPerPkg);
        };

        if ($singleCategoryFocus) {
            // Mode Fokus 1 Kategori (mis. khusus Coklat saja atau khusus Kurma saja):
            // Pilih beberapa varian berbeda dalam kategori tersebut
            $usedPrefixes = [];
            foreach ($ranked as $cand) {
                if (count($selected) >= $targetSlots) {
                    break;
                }
                // Hindari memilih dua ukuran dari nama merek persis sama (termasuk typo huruf ganda seperti 'Coklaat dubai' vs 'Coklat dubai')
                $normName = preg_replace('/([a-z])\1+/i', '$1', mb_strtolower(trim($cand['name'])));
                $prefix = implode(' ', array_slice(preg_split('/\s+/', $normName), 0, 2));
                if (in_array($prefix, $usedPrefixes, true) && count($ranked) > $targetSlots) {
                    continue;
                }

                $qty = $initialQtyFor($cand);
                $cost = $lineCostPerPkg($cand, $qty);
                if ($cost > $maxPerPackage - $spentPerPkg && $cand['price_unit'] === 'gram' && $qty > 250) {
                    $qty = 250;
                    $cost = $lineCostPerPkg($cand, $qty);
                }
                if ($cost <= ($maxPerPackage - $spentPerPkg)) {
                    $selected[$cand['id']] = ['cand' => $cand, 'qty' => $qty];
                    $usedPrefixes[] = $prefix;
                    $spentPerPkg += $cost;
                }
            }
        } else {
            // Mode Paket Campuran Koheren:
            // Pass 1: Isi slot berurutan sesuai tema (MAKSIMAL 1 PRODUK PER FAMILY!)
            $slotOrder = self::OCCASION_SLOTS[$occasion] ?? [];
            if (empty($slotOrder)) {
                $slotOrder = $ranked->pluck('family')->unique()->values()->all();
            }

            foreach ($slotOrder as $family) {
                if (count($selected) >= $targetSlots) {
                    break;
                }
                $familyCandidates = $ranked->where('family', $family)->values();
                foreach ($familyCandidates as $cand) {
                    $qty = $initialQtyFor($cand);
                    $cost = $lineCostPerPkg($cand, $qty);
                    if ($cost > ($maxPerPackage - $spentPerPkg) && $cand['price_unit'] === 'gram' && $qty > 250) {
                        $qty = 250;
                        $cost = $lineCostPerPkg($cand, $qty);
                    }
                    // Cegah 1 slot pertama langsung memakan > 55% budget kalau slot lain belum terisi
                    if (count($selected) < 2 && $cost > ($maxPerPackage * 0.55) && $familyCandidates->count() > 1) {
                        continue;
                    }
                    if ($cost <= ($maxPerPackage - $spentPerPkg)) {
                        $selected[$cand['id']] = ['cand' => $cand, 'qty' => $qty];
                        $usedFamilies[] = $family;
                        $spentPerPkg += $cost;
                        break;
                    }
                }
            }

            // Pass 2: Jika masih kurang dari targetSlots, cari family lain yang BELUM terpakai
            // (TETAP tegakkan aturan keras: tidak pernah ada 2 produk dari family yang sama!)
            foreach ($ranked as $cand) {
                if (count($selected) >= $targetSlots) {
                    break;
                }
                if (in_array($cand['family'], $usedFamilies, true)) {
                    continue;
                }
                $qty = $initialQtyFor($cand);
                $cost = $lineCostPerPkg($cand, $qty);
                if ($cost > ($maxPerPackage - $spentPerPkg) && $cand['price_unit'] === 'gram' && $qty > 250) {
                    $qty = 250;
                    $cost = $lineCostPerPkg($cand, $qty);
                }
                if ($cost <= ($maxPerPackage - $spentPerPkg)) {
                    $selected[$cand['id']] = ['cand' => $cand, 'qty' => $qty];
                    $usedFamilies[] = $cand['family'];
                    $spentPerPkg += $cost;
                }
            }
        }

        // Pass 3: Naikkan kuantitas item yang SUDAH terpilih secara seimbang hingga mendekati budget
        // (Ini menjaga paket tetap bersih tanpa menambah duplikat jenis produk!)
        $maxLineShare = count($selected) >= 4 ? 0.38 : 0.55;
        $maxQtyNonGram = $strategy === 'value' ? 8 : ($strategy === 'premium' ? 4 : 6);
        $maxQtyGram = $strategy === 'value' ? 2000 : 1500;

        $guard = 0;
        while ($spentPerPkg < ($perPackageBudget * 0.94) && $guard < 50) {
            $guard++;
            $addedInLoop = false;

            foreach ($selected as $pid => &$entry) {
                $cand = $entry['cand'];
                $nextQty = $this->nextNiceQty($entry['qty'], $cand['price_unit'], $cand['step']);

                if ($cand['price_unit'] === 'gram' && $nextQty > $maxQtyGram) {
                    continue;
                }
                if ($cand['price_unit'] !== 'gram' && $nextQty > $maxQtyNonGram) {
                    continue;
                }
                if ($onlyInStock && $nextQty > $cand['max_qty_per_pkg']) {
                    continue;
                }

                $oldCost = $lineCostPerPkg($cand, $entry['qty']);
                $newCost = $lineCostPerPkg($cand, $nextQty);
                $delta = $newCost - $oldCost;

                // Jaga proporsi agar 1 item (mis. coklat atau madu) tidak membengkak terlalu dominan
                if ($guard <= 20 && $newCost > ($maxPerPackage * $maxLineShare) && count($selected) >= 3) {
                    continue;
                }

                if ($delta > 0 && ($spentPerPkg + $delta) <= $maxPerPackage) {
                    $entry['qty'] = $nextQty;
                    $spentPerPkg += $delta;
                    $addedInLoop = true;
                }
            }
            unset($entry);

            if (!$addedInLoop) {
                // Jika tertahan oleh batas proporsi di awal, longgarkan 1x agar budget tetap terpakai optimal
                if ($guard <= 20) {
                    $guard = 21;
                    continue;
                }
                break;
            }
        }

        // Pass 4: Pengisi sisa budget terakhir — HANYA naikkan qty item yang sudah ada,
        // ATAU tambah item dari family yang BELUM dipakai sama sekali (ANTI-DOBEL JENIS!)
        $remainingPerPkg = $maxPerPackage - $spentPerPkg;
        if ($remainingPerPkg > 0) {
            // 4a. Coba naikkan qty item terpilih yang deltanya paling pas dengan sisa budget
            $bestBump = true;
            $bumpGuard = 0;
            while ($bestBump && $bumpGuard < 15) {
                $bumpGuard++;
                $bestBump = false;
                $remainingPerPkg = $maxPerPackage - $spentPerPkg;
                $bestPid = null;
                $bestDelta = 0;
                $bestNextQty = 0;

                foreach ($selected as $pid => $entry) {
                    $cand = $entry['cand'];
                    $nextQty = $this->nextNiceQty($entry['qty'], $cand['price_unit'], $cand['step']);
                    if ($onlyInStock && $nextQty > $cand['max_qty_per_pkg']) {
                        continue;
                    }
                    if ($cand['price_unit'] === 'gram' && $nextQty > 3000) {
                        continue;
                    }
                    if ($cand['price_unit'] !== 'gram' && $nextQty > 10) {
                        continue;
                    }
                    $delta = $lineCostPerPkg($cand, $nextQty) - $lineCostPerPkg($cand, $entry['qty']);
                    if ($delta > 0 && $delta <= $remainingPerPkg && $delta > $bestDelta) {
                        $bestDelta = $delta;
                        $bestPid = $pid;
                        $bestNextQty = $nextQty;
                    }
                }

                if ($bestPid !== null) {
                    $selected[$bestPid]['qty'] = $bestNextQty;
                    $spentPerPkg += $bestDelta;
                    $bestBump = true;
                }
            }

            // 4b. Jika sisa masih > 5% budget & belum single-category focus, boleh tambah maks 1 item dari family BARU
            $remainingPerPkg = $maxPerPackage - $spentPerPkg;
            if (!$singleCategoryFocus && $remainingPerPkg >= ($perPackageBudget * 0.05) && count($selected) < 7) {
                $newFamilyFiller = $ranked
                    ->filter(fn (array $c) => !in_array($c['family'], $usedFamilies, true) && $c['step_price'] <= $remainingPerPkg)
                    ->sortByDesc('step_price')
                    ->first();

                if ($newFamilyFiller) {
                    $qty = $newFamilyFiller['step'];
                    $cost = $lineCostPerPkg($newFamilyFiller, $qty);
                    if ($cost <= $remainingPerPkg) {
                        $selected[$newFamilyFiller['id']] = ['cand' => $newFamilyFiller, 'qty' => $qty];
                        $usedFamilies[] = $newFamilyFiller['family'];
                        $spentPerPkg += $cost;
                    }
                }
            }
        }

        // Susun output akhir dengan harga & subtotal akurat (memperhitungkan tier grosir)
        $items = [];
        $totalPerPackage = 0;
        $totalAll = 0;
        $totalCostAll = 0;
        $totalUnitsPerPkg = 0;

        foreach ($selected as $entry) {
            $cand = $entry['cand'];
            $qtyPerPkg = (int) $entry['qty'];
            $totalQty = $qtyPerPkg * $packageCount;
            $resolved = $this->resolvePrice($cand['product'], $totalQty, $priceMode);
            $unitPrice = (int) $resolved['unit_price'];
            $subPerPkg = (int) round($unitPrice * $qtyPerPkg);
            $subAll = $subPerPkg * $packageCount;
            $costAll = (int) round($cand['cost_price'] * $totalQty);

            $totalPerPackage += $subPerPkg;
            $totalAll += $subAll;
            $totalCostAll += $costAll;
            $totalUnitsPerPkg += ($cand['price_unit'] === 'gram' ? 1 : $qtyPerPkg);

            $itemRow = [
                'product_id'           => $cand['id'],
                'sku'                  => $cand['sku'],
                'name'                 => $cand['name'],
                'category'             => $cand['category'],
                'family'               => $cand['family'],
                'price_unit'           => $cand['price_unit'],
                'step'                 => $cand['step'],
                'qty_per_package'      => $qtyPerPkg,
                'total_qty'            => $totalQty,
                'unit_price'           => $unitPrice,
                'pricing_mode'         => $resolved['pricing_mode'],
                'subtotal_per_package' => $subPerPkg,
                'subtotal_total'       => $subAll,
                'available_stock'      => $cand['available_stock'],
                'image_path'           => $cand['image_path'],
            ];

            if ($includeProfitFields) {
                $itemRow['cost_price'] = $cand['cost_price'];
            }

            $items[] = $itemRow;
        }

        $utilization = $budget > 0 ? round(($totalAll / $budget) * 100, 1) : 0.0;
        $result = array_merge($meta, [
            'items'               => $items,
            'total_per_package'   => $totalPerPackage,
            'total_all'           => $totalAll,
            'remaining_budget'    => $budget - $totalAll,
            'utilization_pct'     => $utilization,
            'total_units_per_pkg' => $totalUnitsPerPkg,
            'warning'             => null,
        ]);

        if ($includeProfitFields) {
            $profit = $totalAll - $totalCostAll;
            $result['total_cost'] = $totalCostAll;
            $result['estimated_profit'] = $profit;
            $result['profit_margin_pct'] = $totalAll > 0 ? round(($profit / $totalAll) * 100, 1) : 0.0;
        }

        return $result;
    }

    /**
     * Ambil seluruh template tersimpan dan hidrasi dengan harga & stok produk TERBARU (zero N+1).
     */
    public function listTemplates(?int $budgetFilter = null, ?int $locationId = null, bool $includeProfitFields = false, bool $shopOnly = false): array
    {
        if (!BudgetPackageTemplate::tableReady()) {
            return [];
        }

        $query = BudgetPackageTemplate::with('creator:id,name')->latest('updated_at');
        if ($shopOnly) {
            $query->where('show_in_shop', true);
        }
        $templates = $query->get();

        if ($templates->isEmpty()) {
            return [];
        }

        // Eager-load semua product_id yang direferensikan dalam 1 query
        $allProductIds = $templates->flatMap(function (BudgetPackageTemplate $t) {
            return collect($t->items ?? [])->pluck('product_id');
        })->filter()->map(fn ($id) => (int) $id)->unique()->values()->all();

        $productsMap = !empty($allProductIds)
            ? Product::whereIn('id', $allProductIds)
                ->with(['productStocks', 'bundleItems.product.productStocks'])
                ->get()
                ->keyBy('id')
            : collect();

        $hydrated = $templates->map(function (BudgetPackageTemplate $tpl) use (
            $productsMap,
            $budgetFilter,
            $locationId,
            $includeProfitFields
        ) {
            return $this->hydrateTemplate($tpl, $productsMap, $budgetFilter, $locationId, $includeProfitFields);
        });

        if ($budgetFilter && $budgetFilter > 0) {
            $hydrated = $hydrated->sortBy([
                fn (array $a, array $b) => ($b['is_budget_match'] ? 1 : 0) <=> ($a['is_budget_match'] ? 1 : 0),
                fn (array $a, array $b) => abs($a['target_budget'] - $budgetFilter) <=> abs($b['target_budget'] - $budgetFilter),
            ]);
        }

        return $hydrated->values()->all();
    }

    /**
     * Hidrasi 1 template dengan harga jual, tier grosir/reseller, dan stok live terbaru.
     */
    public function hydrateTemplate(
        BudgetPackageTemplate $tpl,
        ?Collection $productsMap = null,
        ?int $budgetFilter = null,
        ?int $locationId = null,
        bool $includeProfitFields = false
    ): array {
        $rawItems = is_array($tpl->items) ? $tpl->items : [];
        if ($productsMap === null) {
            $ids = collect($rawItems)->pluck('product_id')->filter()->map(fn ($id) => (int) $id)->unique()->all();
            $productsMap = !empty($ids)
                ? Product::whereIn('id', $ids)->with(['productStocks', 'bundleItems.product.productStocks'])->get()->keyBy('id')
                : collect();
        }

        $pkgCount = max(1, (int) ($tpl->package_count ?: 1));
        $priceMode = $tpl->price_mode === 'reseller' ? 'reseller' : 'retail';
        $targetBudget = max(0, (int) $tpl->target_budget);

        $items = [];
        $totalPerPkg = 0;
        $totalAll = 0;
        $totalCostAll = 0;
        $missingItems = [];
        $lowStockItems = [];

        foreach ($rawItems as $row) {
            $pid = (int) ($row['product_id'] ?? 0);
            $qtyPerPkg = max(0, (int) round((float) ($row['qty_per_package'] ?? $row['qty'] ?? 0)));
            if ($pid <= 0 || $qtyPerPkg <= 0) {
                continue;
            }

            /** @var Product|null $prod */
            $prod = $productsMap->get($pid);
            if (!$prod || !$prod->is_active || (int) $prod->selling_price <= 0) {
                $missingItems[] = (string) ($row['name_snapshot'] ?? ('Produk #' . $pid));
                continue;
            }

            $unit = strtolower(trim((string) ($prod->price_unit ?: 'pcs')));
            $step = $this->stepForUnit($unit);
            $totalQty = $qtyPerPkg * $pkgCount;
            $resolved = $this->resolvePrice($prod, $totalQty, $priceMode);
            $unitPrice = (int) $resolved['unit_price'];
            $subPerPkg = (int) round($unitPrice * $qtyPerPkg);
            $subAll = $subPerPkg * $pkgCount;

            $availableStock = $locationId !== null
                ? (float) $prod->getStockAtLocation($locationId)
                : (float) $prod->stock;
            $availableStock = max(0.0, round($availableStock, 2));

            if ($totalQty > $availableStock) {
                $lowStockItems[] = (string) $prod->name;
            }

            $totalPerPkg += $subPerPkg;
            $totalAll += $subAll;
            $totalCostAll += (int) round((int) $prod->cost_price * $totalQty);

            $itemRow = [
                'product_id'           => (int) $prod->id,
                'sku'                  => (string) ($prod->sku ?? ''),
                'name'                 => (string) $prod->name,
                'category'             => (string) ($prod->category ?? 'Umum'),
                'family'               => $this->detectProductFamily((string) $prod->name, $prod->category),
                'price_unit'           => $unit,
                'step'                 => $step,
                'qty_per_package'      => $qtyPerPkg,
                'total_qty'            => $totalQty,
                'unit_price'           => $unitPrice,
                'pricing_mode'         => $resolved['pricing_mode'],
                'subtotal_per_package' => $subPerPkg,
                'subtotal_total'       => $subAll,
                'available_stock'      => $availableStock,
                'image_path'           => $prod->image_path ? ('/storage/' . ltrim($prod->image_path, '/')) : null,
            ];

            if ($includeProfitFields) {
                $itemRow['cost_price'] = (int) $prod->cost_price;
            }

            $items[] = $itemRow;
        }

        $isMatch = false;
        if ($budgetFilter && $budgetFilter > 0 && $targetBudget > 0) {
            $diffRatio = abs($targetBudget - $budgetFilter) / $budgetFilter;
            $isMatch = $diffRatio <= 0.18;
        }

        $result = [
            'id'                => (int) $tpl->id,
            'title'             => (string) $tpl->title,
            'target_budget'     => $targetBudget,
            'occasion'          => (string) $tpl->occasion,
            'occasion_label'    => self::OCCASION_LABELS[$tpl->occasion] ?? 'Paket Custom',
            'package_count'     => $pkgCount,
            'price_mode'        => $priceMode,
            'notes'             => (string) ($tpl->notes ?? ''),
            'show_in_shop'      => (bool) $tpl->show_in_shop,
            'created_by'        => $tpl->created_by ? (int) $tpl->created_by : null,
            'creator_name'      => $tpl->creator?->name ?? 'Tim Toko',
            'updated_at_label'  => $tpl->updated_at ? $tpl->updated_at->format('d/m/Y') : '',
            'items'             => $items,
            'total_per_package' => $totalPerPkg,
            'total_all'         => $totalAll,
            'remaining_budget'  => $targetBudget - $totalAll,
            'utilization_pct'   => $targetBudget > 0 ? round(($totalAll / $targetBudget) * 100, 1) : 0.0,
            'missing_items'     => $missingItems,
            'low_stock_items'   => $lowStockItems,
            'is_budget_match'   => $isMatch,
        ];

        if ($includeProfitFields) {
            $profit = $totalAll - $totalCostAll;
            $result['total_cost'] = $totalCostAll;
            $result['estimated_profit'] = $profit;
            $result['profit_margin_pct'] = $totalAll > 0 ? round(($profit / $totalAll) * 100, 1) : 0.0;
        }

        return $result;
    }
}
