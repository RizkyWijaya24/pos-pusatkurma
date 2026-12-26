<?php

namespace App\Http\Controllers;

use App\Models\BudgetPackageTemplate;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockLocation;
use App\Services\BudgetPackageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BudgetPlannerController extends Controller
{
    public function __construct(
        private readonly BudgetPackageService $budgetService
    ) {
    }

    /**
     * Halaman utama Simulasi & Generator Paket Sesuai Budget (Admin, Kasir, Owner).
     */
    public function index()
    {
        $user = auth()->user();
        $canSeeProfit = $user && ($user->isAdmin() || $user->isOwner());
        $canCreateOrder = $user && ($user->isAdmin() || $user->isOwner());

        $locations = StockLocation::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        $products = $this->budgetService->getCatalogForPlanner($canSeeProfit);

        $categories = Category::orderBy('name')->pluck('name')
            ->merge(collect($products)->pluck('category'))
            ->filter(fn ($c) => !empty(trim((string) $c)))
            ->unique()
            ->sort()
            ->values()
            ->all();

        $shopName = Setting::get('shop_name', 'Pusat Kurma Cianjur');
        $shopWhatsapp = Setting::get('shop_whatsapp', '');
        $templatesReady = BudgetPackageTemplate::tableReady();
        $templates = $templatesReady
            ? $this->budgetService->listTemplates(1200000, null, $canSeeProfit)
            : [];

        return view('admin.budget-planner.index', [
            'locations'      => $locations,
            'categories'     => $categories,
            'products'       => $products,
            'occasions'      => BudgetPackageService::OCCASION_LABELS,
            'templates'      => $templates,
            'templatesReady' => $templatesReady,
            'canSeeProfit'   => $canSeeProfit,
            'canCreateOrder' => $canCreateOrder,
            'canManageAllTemplates' => $canSeeProfit,
            'currentUserId'  => $user ? (int) $user->id : 0,
            'shopName'       => $shopName,
            'shopWhatsapp'   => $shopWhatsapp,
        ]);
    }

    /**
     * POST /budget-planner/generate — Racik 3 contoh opsi paket (atau 1 opsi saat Acak Ulang).
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'budget'               => 'required|integer|min:10000|max:500000000',
            'package_count'        => 'nullable|integer|min:1|max:500',
            'occasion'             => 'nullable|string|in:umroh,hampers,harian,ibadah,reseller,custom',
            'price_mode'           => 'nullable|string|in:retail,reseller',
            'location_id'          => 'nullable|integer|exists:stock_locations,id',
            'only_in_stock'        => 'nullable|boolean',
            'allow_tolerance'      => 'nullable|boolean',
            'include_categories'   => 'nullable|array',
            'include_categories.*' => 'string|max:120',
            'exclude_categories'   => 'nullable|array',
            'exclude_categories.*' => 'string|max:120',
            'seed'                 => 'nullable|integer|min:0|max:999999',
            'strategy'             => 'nullable|string|in:balanced,premium,value',
        ]);

        $user = auth()->user();
        $canSeeProfit = $user && ($user->isAdmin() || $user->isOwner());

        $result = $this->budgetService->generateOptions($validated, $canSeeProfit);

        return response()->json([
            'success' => true,
            'data'    => $result,
        ]);
    }

    /**
     * POST /budget-planner/export-pdf — Unduh brosur penawaran paket resmi A4 (PDF).
     * Tidak pernah menyertakan data HPP / margin profit.
     */
    public function exportPdf(Request $request)
    {
        $rawPayload = $request->input('payload');
        $payload = is_string($rawPayload) ? json_decode($rawPayload, true) : $request->all();

        if (!is_array($payload) || empty($payload['options']) || !is_array($payload['options'])) {
            return back()->with('error', 'Data paket kosong. Silakan buat simulasi paket terlebih dahulu.');
        }

        $budget = max(0, (int) ($payload['budget'] ?? 0));
        $packageCount = max(1, (int) ($payload['package_count'] ?? 1));
        $occasionLabel = trim((string) ($payload['occasion_label'] ?? 'Paket Custom'));
        $customerName = trim((string) ($payload['customer_name'] ?? ''));
        $customerPhone = trim((string) ($payload['customer_phone'] ?? ''));
        $notes = trim((string) ($payload['notes'] ?? ''));
        $branchLabel = trim((string) ($payload['branch_label'] ?? 'Gabungan Semua Cabang'));

        // Kumpulkan product_id untuk verifikasi nama/satuan resmi
        $allProductIds = [];
        foreach ($payload['options'] as $opt) {
            foreach (($opt['items'] ?? []) as $it) {
                if (!empty($it['product_id'])) {
                    $allProductIds[] = (int) $it['product_id'];
                }
            }
        }
        $productsMap = !empty($allProductIds)
            ? Product::whereIn('id', array_unique($allProductIds))->get()->keyBy('id')
            : collect();

        $sanitizedOptions = [];
        foreach ($payload['options'] as $opt) {
            $optItems = [];
            $optTotalPerPkg = 0;

            foreach (($opt['items'] ?? []) as $it) {
                $qtyPerPkg = max(0, (float) ($it['qty_per_package'] ?? 0));
                if ($qtyPerPkg <= 0) {
                    continue;
                }
                $prod = !empty($it['product_id']) ? $productsMap->get((int) $it['product_id']) : null;
                $name = $prod ? (string) $prod->name : trim((string) ($it['name'] ?? 'Produk'));
                $unit = $prod ? (string) ($prod->price_unit ?? 'pcs') : trim((string) ($it['price_unit'] ?? 'pcs'));
                $unitPrice = max(0, (int) ($it['unit_price'] ?? ($prod ? $prod->selling_price : 0)));
                $subPerPkg = (int) round($unitPrice * $qtyPerPkg);
                $subTotal = $subPerPkg * $packageCount;
                $optTotalPerPkg += $subPerPkg;

                $optItems[] = [
                    'name'                 => $name,
                    'category'             => $prod ? (string) ($prod->category ?? '') : trim((string) ($it['category'] ?? '')),
                    'price_unit'           => $unit,
                    'qty_per_package'      => $qtyPerPkg,
                    'total_qty'            => $qtyPerPkg * $packageCount,
                    'unit_price'           => $unitPrice,
                    'subtotal_per_package' => $subPerPkg,
                    'subtotal_total'       => $subTotal,
                ];
            }

            if (empty($optItems)) {
                continue;
            }

            $optTotalAll = $optTotalPerPkg * $packageCount;
            $sanitizedOptions[] = [
                'title'             => trim((string) ($opt['title'] ?? 'Opsi Paket')),
                'badge'             => trim((string) ($opt['badge'] ?? '')),
                'subtitle'          => trim((string) ($opt['subtitle'] ?? '')),
                'items'             => $optItems,
                'total_per_package' => $optTotalPerPkg,
                'total_all'         => $optTotalAll,
                'remaining_budget'  => $budget - $optTotalAll,
            ];
        }

        if (empty($sanitizedOptions)) {
            return back()->with('error', 'Tidak ada item di opsi yang dipilih untuk dicetak PDF.');
        }

        $pdf = Pdf::loadView('admin.budget-planner.pdf', [
            'budget'        => $budget,
            'packageCount'  => $packageCount,
            'occasionLabel' => $occasionLabel,
            'customerName'  => $customerName,
            'customerPhone' => $customerPhone,
            'notes'         => $notes,
            'branchLabel'   => $branchLabel,
            'options'       => $sanitizedOptions,
            'generatedAt'   => now()->format('d/m/Y H:i'),
            'shopProfile'   => Setting::shopProfile(),
            'shopWhatsapp'  => Setting::get('shop_whatsapp', ''),
        ])->setPaper('a4', 'portrait');

        $slug = 'penawaran-paket-rp-' . number_format($budget, 0, '', '') . '-' . now()->format('Ymd-Hi') . '.pdf';

        return $pdf->download($slug);
    }

    /**
     * GET /budget-planner/templates — Daftar template tersimpan dengan harga & stok live.
     */
    public function listTemplates(Request $request)
    {
        if (!BudgetPackageTemplate::tableReady()) {
            return response()->json([
                'success' => true,
                'ready'   => false,
                'templates' => [],
            ]);
        }

        $user = auth()->user();
        $canSeeProfit = $user && ($user->isAdmin() || $user->isOwner());
        $budget = $request->filled('budget') ? max(0, (int) $request->input('budget')) : null;
        $locationId = $request->filled('location_id') ? (int) $request->input('location_id') : null;

        return response()->json([
            'success'   => true,
            'ready'     => true,
            'templates' => $this->budgetService->listTemplates($budget, $locationId, $canSeeProfit),
        ]);
    }

    /**
     * POST /budget-planner/templates — Simpan racikan paket ke Bank Template.
     */
    public function storeTemplate(Request $request)
    {
        if (!BudgetPackageTemplate::tableReady()) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel template belum dimigrasi. Jalankan php artisan migrate terlebih dahulu.',
            ], 503);
        }

        $validated = $request->validate([
            'title'                   => 'required|string|min:3|max:160',
            'target_budget'           => 'required|integer|min:10000|max:500000000',
            'occasion'                => 'nullable|string|in:umroh,hampers,harian,ibadah,reseller,custom',
            'package_count'           => 'nullable|integer|min:1|max:500',
            'price_mode'              => 'nullable|string|in:retail,reseller',
            'notes'                   => 'nullable|string|max:1000',
            'show_in_shop'            => 'nullable|boolean',
            'items'                   => 'required|array|min:1|max:40',
            'items.*.product_id'      => 'required|integer|exists:products,id',
            'items.*.qty_per_package' => 'required|numeric|min:1|max:100000',
            'items.*.name_snapshot'   => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $isManager = $user && ($user->isAdmin() || $user->isOwner());

        // Simpan referensi product_id + qty (+ snapshot nama untuk info jika nanti produk dihapus)
        $prodNames = Product::whereIn('id', collect($validated['items'])->pluck('product_id')->unique()->all())
            ->pluck('name', 'id');

        $cleanItems = collect($validated['items'])->map(function ($it) use ($prodNames) {
            $pid = (int) $it['product_id'];
            return [
                'product_id'      => $pid,
                'qty_per_package' => (int) round((float) $it['qty_per_package']),
                'name_snapshot'   => (string) ($prodNames->get($pid) ?? ($it['name_snapshot'] ?? 'Produk')),
            ];
        })->values()->all();

        $template = BudgetPackageTemplate::create([
            'title'         => trim($validated['title']),
            'target_budget' => (int) $validated['target_budget'],
            'occasion'      => (string) ($validated['occasion'] ?? 'umroh'),
            'package_count' => max(1, (int) ($validated['package_count'] ?? 1)),
            'price_mode'    => ($validated['price_mode'] ?? 'retail') === 'reseller' ? 'reseller' : 'retail',
            'items'         => $cleanItems,
            'notes'         => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
            'show_in_shop'  => $isManager ? (bool) ($validated['show_in_shop'] ?? false) : false,
            'created_by'    => $user?->id,
        ]);

        if ($template->show_in_shop) {
            \App\Support\PosCache::flushProducts();
        }

        $template->load('creator:id,name');
        $hydrated = $this->budgetService->hydrateTemplate(
            $template,
            null,
            (int) $validated['target_budget'],
            null,
            $isManager
        );

        return response()->json([
            'success'  => true,
            'message'  => 'Template "' . $template->title . '" berhasil disimpan ke Bank Template.',
            'template' => $hydrated,
        ], 201);
    }

    /**
     * PUT /budget-planner/templates/{template} — Perbarui metadata/status tampil di /shop.
     */
    public function updateTemplate(Request $request, BudgetPackageTemplate $template)
    {
        $user = auth()->user();
        $isManager = $user && ($user->isAdmin() || $user->isOwner());

        if (!$isManager && (int) $template->created_by !== (int) ($user?->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat mengubah template yang Anda buat sendiri.',
            ], 403);
        }

        $validated = $request->validate([
            'title'        => 'sometimes|required|string|min:3|max:160',
            'notes'        => 'nullable|string|max:1000',
            'show_in_shop' => 'nullable|boolean',
        ]);

        if (array_key_exists('title', $validated)) {
            $template->title = trim($validated['title']);
        }
        if (array_key_exists('notes', $validated)) {
            $template->notes = $validated['notes'] !== null ? trim((string) $validated['notes']) : null;
        }
        $wasInShop = (bool) $template->show_in_shop;
        if ($isManager && $request->has('show_in_shop')) {
            $template->show_in_shop = $request->boolean('show_in_shop');
        }
        $template->save();
        if ($wasInShop || $template->show_in_shop) {
            \App\Support\PosCache::flushProducts();
        }
        $template->load('creator:id,name');

        return response()->json([
            'success'  => true,
            'message'  => 'Template "' . $template->title . '" berhasil diperbarui.',
            'template' => $this->budgetService->hydrateTemplate($template, null, null, null, $isManager),
        ]);
    }

    /**
     * DELETE /budget-planner/templates/{template} — Hapus template dari Bank Template.
     */
    public function destroyTemplate(BudgetPackageTemplate $template)
    {
        $user = auth()->user();
        $isManager = $user && ($user->isAdmin() || $user->isOwner());

        if (!$isManager && (int) $template->created_by !== (int) ($user?->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat menghapus template yang Anda buat sendiri.',
            ], 403);
        }

        $wasInShop = (bool) $template->show_in_shop;
        $title = $template->title;
        $template->delete();
        if ($wasInShop) {
            \App\Support\PosCache::flushProducts();
        }

        return response()->json([
            'success' => true,
            'message' => 'Template "' . $title . '" dihapus dari Bank Template.',
        ]);
    }
}
