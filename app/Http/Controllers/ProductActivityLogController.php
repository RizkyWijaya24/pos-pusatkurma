<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductActivityLogController extends Controller
{
    /**
     * Tampilkan halaman Log Aktivitas & Riwayat Perubahan Produk (Admin & Owner).
     */
    public function index(Request $request)
    {
        $tableReady = ProductActivityLog::tableReady();
        $selectedProduct = null;

        if ($request->filled('product_id')) {
            $selectedProduct = Product::select('id', 'name', 'sku')->find((int) $request->product_id);
        }

        $actors = User::whereIn('role', ['admin', 'owner'])
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        if (!$tableReady) {
            return view('owner.product-activity-log', [
                'tableReady'      => false,
                'logs'            => collect(),
                'stats'           => ['total' => 0, 'created' => 0, 'price_updated' => 0, 'renamed' => 0],
                'actors'          => $actors,
                'selectedProduct' => $selectedProduct,
                'shareProducts'   => [],
                'shopName'        => \App\Models\Setting::get('shop_name', 'Pusat Kurma Cianjur'),
                'shopUrl'         => url('/shop'),
            ]);
        }

        $baseQuery = $this->buildFilteredQuery($request);

        $statsRow = (clone $baseQuery)
            ->selectRaw("
                COUNT(id) as total,
                SUM(CASE WHEN action_type = 'created' THEN 1 ELSE 0 END) as created_cnt,
                SUM(CASE WHEN action_type = 'renamed' THEN 1 ELSE 0 END) as renamed_cnt,
                SUM(CASE WHEN action_type = 'price_updated' OR changes LIKE '%\"cost_price\"%' OR changes LIKE '%\"selling_price\"%' OR changes LIKE '%\"reseller_price\"%' OR changes LIKE '%\"price_tiers\"%' THEN 1 ELSE 0 END) as price_cnt
            ")
            ->first();

        $stats = [
            'total'         => (int) ($statsRow->total ?? 0),
            'created'       => (int) ($statsRow->created_cnt ?? 0),
            'price_updated' => (int) ($statsRow->price_cnt ?? 0),
            'renamed'       => (int) ($statsRow->renamed_cnt ?? 0),
        ];

        $logs = (clone $baseQuery)
            ->with('product:id,sku,name,category,selling_price,reseller_price,price_unit,stock,is_active,price_tiers')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        // Kumpulkan produk baru / ter-update yang sudah memiliki harga jual (> 0) untuk 1-klik Share WA
        $shareProducts = (clone $baseQuery)
            ->whereNotNull('product_id')
            ->whereIn('action_type', ['created', 'price_updated', 'multiple_updated'])
            ->with('product:id,sku,name,category,selling_price,reseller_price,price_unit,stock,is_active,price_tiers')
            ->orderByDesc('created_at')
            ->limit(60)
            ->get()
            ->map(fn ($log) => $log->product)
            ->filter(fn ($p) => $p && (int) $p->selling_price > 0)
            ->unique('id')
            ->values()
            ->map(fn ($p) => [
                'id'             => (int) $p->id,
                'sku'            => (string) ($p->sku ?? ''),
                'name'           => (string) $p->name,
                'category'       => (string) ($p->category ?? 'Umum'),
                'selling_price'  => (int) $p->selling_price,
                'reseller_price' => $p->reseller_price !== null && (int) $p->reseller_price > 0 ? (int) $p->reseller_price : null,
                'price_unit'     => (string) ($p->price_unit ?? 'pcs'),
                'price_tiers'    => is_array($p->price_tiers) ? $p->price_tiers : [],
                'stock'          => (float) $p->stock,
                'is_active'      => (bool) $p->is_active,
            ])
            ->all();

        $shopName = \App\Models\Setting::get('shop_name', 'Pusat Kurma Cianjur');
        $shopUrl = url('/shop');

        return view('owner.product-activity-log', compact(
            'tableReady',
            'logs',
            'stats',
            'actors',
            'selectedProduct',
            'shareProducts',
            'shopName',
            'shopUrl'
        ));
    }

    /**
     * Backfill aman (anti-duplikat) untuk menarik produk baru yang didaftarkan sebelum migrasi log dijalankan.
     */
    public function backfill(Request $request)
    {
        if (!ProductActivityLog::tableReady()) {
            return redirect()->route('owner.product-logs')
                ->with('error', 'Tabel log aktivitas produk belum dimigrasi.');
        }

        $validated = $request->validate([
            'since_date' => 'nullable|date',
        ]);

        $sinceDate = !empty($validated['since_date'])
            ? Carbon::parse($validated['since_date'])->startOfDay()
            : now()->subDays(7)->startOfDay();

        $alreadyLoggedIds = ProductActivityLog::where('action_type', 'created')
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $missingProducts = Product::query()
            ->where('created_at', '>=', $sinceDate)
            ->when(!empty($alreadyLoggedIds), fn ($q) => $q->whereNotIn('id', $alreadyLoggedIds))
            ->orderBy('created_at')
            ->get();

        if ($missingProducts->isEmpty()) {
            return redirect()->route('owner.product-logs', ['start_date' => $sinceDate->format('Y-m-d')])
                ->with('success', 'Semua produk baru sejak ' . $sinceDate->format('d/m/Y') . ' sudah tercatat di log (tidak ada yang terlewat).');
        }

        // Cek apakah produk terhubung ke PurchaseItem agar sumbernya akurat ('purchase_quick_create' vs 'admin_product')
        $purchaseProductIds = [];
        try {
            $purchaseProductIds = \App\Models\PurchaseItem::whereIn('product_id', $missingProducts->pluck('id')->all())
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->all();
        } catch (\Throwable) {
        }

        $actor = ProductActivityLog::currentActor();
        $inserted = 0;

        foreach ($missingProducts as $product) {
            $cost = (int) ($product->cost_price ?? 0);
            $sell = (int) ($product->selling_price ?? 0);
            $unit = (string) ($product->price_unit ?? 'pcs');
            $cat  = (string) ($product->category ?? '-');
            $isDraft = ($sell <= 0 && !$product->is_active);
            $fromPurchase = in_array((int) $product->id, $purchaseProductIds, true);

            $changes = [
                'name'          => ['label' => 'Nama Produk', 'old' => null, 'new' => $product->name],
                'sku'           => ['label' => 'SKU', 'old' => null, 'new' => $product->sku],
                'category'      => ['label' => 'Kategori', 'old' => null, 'new' => $cat],
                'cost_price'    => ['label' => 'Harga Modal (HPP)', 'old' => null, 'new' => $cost],
                'selling_price' => ['label' => 'Harga Jual', 'old' => null, 'new' => $sell],
                'price_unit'    => ['label' => 'Satuan', 'old' => null, 'new' => $unit],
            ];
            if ($product->reseller_price !== null) {
                $changes['reseller_price'] = ['label' => 'Harga Reseller', 'old' => null, 'new' => (int) $product->reseller_price];
            }

            $summary = 'Produk baru didaftarkan' . ($isDraft ? ' (Draft)' : '')
                . " (Kategori: {$cat} · HPP Rp " . number_format($cost, 0, ',', '.')
                . ' · Jual Rp ' . number_format($sell, 0, ',', '.') . "/{$unit})";

            ProductActivityLog::create([
                'product_id'      => $product->id,
                'product_name'    => (string) $product->name,
                'product_sku'     => $product->sku ? (string) $product->sku : null,
                'action_type'     => 'created',
                'source'          => $fromPurchase ? 'purchase_quick_create' : 'admin_product',
                'summary'         => mb_substr($summary, 0, 500),
                'changes'         => $changes,
                'changed_by'      => $actor['id'],
                'changed_by_name' => $actor['name'],
                'notes'           => 'Backfill riwayat produk (terdaftar sebelum migrasi tabel log)',
                'created_at'      => $product->created_at ?? now(),
            ]);
            $inserted++;
        }

        return redirect()->route('owner.product-logs', ['start_date' => $sinceDate->format('Y-m-d')])
            ->with('success', "Berhasil menarik {$inserted} produk baru sejak " . $sinceDate->format('d/m/Y') . ' ke Log Aktivitas Produk.');
    }

    /**
     * Export Log Aktivitas Produk sebagai file Excel (.xls) mengikuti filter aktif.
     */
    public function export(Request $request)
    {
        if (!ProductActivityLog::tableReady()) {
            return redirect()->route('owner.product-logs')
                ->with('error', 'Tabel log aktivitas produk belum dimigrasi.');
        }

        $logs = $this->buildFilteredQuery($request)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(2000)
            ->get();

        $filename = 'Log_Aktivitas_Produk_' . now()->format('Y-m-d_His') . '.xls';
        $shopName = \App\Models\Setting::shopProfile()['upper_name'];
        $printedBy = (auth()->user()?->name ?? 'Admin') . ' (' . ucfirst((string) (auth()->user()?->role ?? 'admin')) . ')';

        $render = function () use ($logs, $shopName, $printedBy) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
            echo '<style>body{font-family:Arial,sans-serif;}table{border-collapse:collapse;width:100%;}th{background:#065f46;color:#fff;padding:8px 10px;border:1px solid #047857;font-size:10pt;}td{border:1px solid #d1fae5;padding:7px 9px;font-size:9.5pt;vertical-align:top;}</style>';
            echo '</head><body>';
            echo '<h3 style="margin:0 0 4px;">LOG AKTIVITAS &amp; RIWAYAT PERUBAHAN PRODUK — ' . htmlspecialchars($shopName) . '</h3>';
            echo '<p style="margin:0 0 12px;font-size:9pt;color:#475569;">Dicetak: ' . now()->translatedFormat('d F Y H:i') . ' oleh ' . htmlspecialchars($printedBy) . ' (' . $logs->count() . ' baris)</p>';
            echo '<table><thead><tr>';
            echo '<th>Waktu</th><th>Produk</th><th>SKU</th><th>Jenis Aksi</th><th>Rincian Perubahan</th><th>Sumber</th><th>Catatan</th><th>Pelaku</th>';
            echo '</tr></thead><tbody>';

            foreach ($logs as $log) {
                echo '<tr>';
                echo '<td>' . ($log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-') . '</td>';
                echo '<td><strong>' . htmlspecialchars((string) $log->product_name) . '</strong></td>';
                echo '<td>' . htmlspecialchars((string) ($log->product_sku ?: '-')) . '</td>';
                echo '<td>' . htmlspecialchars($log->action_meta['label']) . '</td>';
                echo '<td>' . htmlspecialchars((string) $log->summary) . '</td>';
                echo '<td>' . htmlspecialchars($log->source_label) . '</td>';
                echo '<td>' . htmlspecialchars((string) ($log->notes ?: '-')) . '</td>';
                echo '<td>' . htmlspecialchars((string) ($log->changed_by_name ?: 'Sistem')) . '</td>';
                echo '</tr>';
            }

            if ($logs->isEmpty()) {
                echo '<tr><td colspan="8" style="text-align:center;color:#64748b;">Belum ada data log aktivitas produk.</td></tr>';
            }

            echo '</tbody></table></body></html>';
        };

        return response()->streamDownload($render, $filename, [
            'Content-Type'  => 'application/vnd.ms-excel; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = ProductActivityLog::query();

        if ($request->filled('product_id')) {
            $query->where('product_id', (int) $request->product_id);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('product_name', 'like', "%{$term}%")
                  ->orWhere('product_sku', 'like', "%{$term}%")
                  ->orWhere('summary', 'like', "%{$term}%")
                  ->orWhere('notes', 'like', "%{$term}%")
                  ->orWhere('changes', 'like', "%{$term}%");
            });
        }

        if ($request->filled('action_type') && $request->action_type !== 'all') {
            $action = (string) $request->action_type;
            if ($action === 'price_updated') {
                // Sertakan juga log gabungan (mis. rename + update harga sekaligus)
                $query->where(function ($q) {
                    $q->where('action_type', 'price_updated')
                      ->orWhere('changes', 'like', '%"cost_price"%')
                      ->orWhere('changes', 'like', '%"selling_price"%')
                      ->orWhere('changes', 'like', '%"reseller_price"%')
                      ->orWhere('changes', 'like', '%"price_tiers"%');
                })->where('action_type', '!=', 'created')->where('action_type', '!=', 'deleted');
            } else {
                $query->where('action_type', $action);
            }
        }

        if ($request->filled('source') && $request->source !== 'all') {
            $query->where('source', (string) $request->source);
        }

        if ($request->filled('changed_by')) {
            $query->where('changed_by', (int) $request->changed_by);
        }

        if ($request->filled('start_date') || $request->filled('end_date')) {
            try {
                $from = $request->filled('start_date')
                    ? Carbon::parse($request->start_date)->startOfDay()
                    : Carbon::create(2000, 1, 1)->startOfDay();
                $to = $request->filled('end_date')
                    ? Carbon::parse($request->end_date)->endOfDay()
                    : Carbon::now()->endOfDay();
                $query->whereBetween('created_at', [$from, $to]);
            } catch (\Throwable) {
            }
        }

        return $query;
    }
}
