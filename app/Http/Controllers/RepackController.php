<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductConversion;
use App\Models\RepackLog;
use App\Models\StockLocation;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepackController extends Controller
{
    public function __construct(private StockService $stockService) {}

    /**
     * Tampilkan riwayat repack/pecah stok (Admin only).
     */
    public function index(Request $request)
    {
        $query = RepackLog::with(['location', 'sourceProduct', 'creator', 'items.targetProduct'])
            ->latest();

        // Filter lokasi
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $repacks   = $query->paginate(15)->withQueryString();
        $locations = StockLocation::active()->orderBy('name')->get();

        return view('admin.repack.index', compact('repacks', 'locations'));
    }

    /**
     * Form buat repack baru.
     */
    public function create()
    {
        $locations = StockLocation::active()->orderBy('name')->get();
        // Hanya ambil produk yang memiliki data konversi terdaftar (opsi)
        // Atau ambil semua produk agar flexible
        $products = Product::orderBy('name')->get();

        return view('admin.repack.create', compact('locations', 'products'));
    }

    /**
     * Simpan proses repack baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_id'               => 'required|exists:stock_locations,id',
            'source_product_id'         => 'required|exists:products,id',
            'source_quantity'           => 'required|numeric|min:0.01',
            'notes'                     => 'nullable|string|max:500',
            'items'                     => 'required|array|min:1',
            'items.*.target_product_id' => 'required|exists:products,id',
            'items.*.target_quantity'   => 'required|numeric|min:0.01',
            'items.*.additional_packaging_cost' => 'nullable|integer|min:0',
        ]);

        try {
            $repackLog = $this->stockService->repackProduct(
                intval($validated['location_id']),
                intval($validated['source_product_id']),
                floatval($validated['source_quantity']),
                $validated['items'],
                auth()->id(),
                $validated['notes'] ?? ''
            );

            return response()->json([
                'success' => true,
                'message' => 'Proses repack/pecah stok berhasil disimpan! Stok dan HPP telah disesuaikan.',
                'redirect' => route('admin.repack.index'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Halaman Quick Repack terkunci untuk Kasir (hanya di cabang sendiri & wajib ikut ProductConversion).
     */
    public function kasirPage()
    {
        $kasir = auth()->user();
        $myLocation = StockLocation::active()
            ->where('name', $kasir->branch)
            ->first();

        $stockByProduct = collect();
        if ($myLocation) {
            $stockByProduct = \App\Models\ProductStock::where('location_id', $myLocation->id)
                ->pluck('stock', 'product_id');
        }

        $conversions = ProductConversion::with(['sourceProduct', 'targetProduct'])
            ->whereHas('sourceProduct', fn ($q) => $q->where('is_active', true))
            ->whereHas('targetProduct', fn ($q) => $q->where('is_active', true))
            ->get()
            ->map(function ($conv) use ($stockByProduct) {
                return [
                    'id' => $conv->id,
                    'conversion_rate' => (float) $conv->conversion_rate,
                    'source_id' => $conv->source_product_id,
                    'source_name' => $conv->sourceProduct->name,
                    'source_sku' => $conv->sourceProduct->sku,
                    'source_unit' => $conv->sourceProduct->price_unit,
                    'source_stock' => (float) ($stockByProduct[$conv->source_product_id] ?? 0),
                    'target_id' => $conv->target_product_id,
                    'target_name' => $conv->targetProduct->name,
                    'target_sku' => $conv->targetProduct->sku,
                    'target_unit' => $conv->targetProduct->price_unit,
                    'target_stock' => (float) ($stockByProduct[$conv->target_product_id] ?? 0),
                ];
            })
            ->sortBy('source_name')
            ->values();

        $recentRepacks = $myLocation
            ? RepackLog::with(['sourceProduct', 'creator', 'items.targetProduct'])
                ->where('location_id', $myLocation->id)
                ->latest()
                ->take(15)
                ->get()
            : collect();

        return view('kasir.repack', compact('kasir', 'myLocation', 'conversions', 'recentRepacks'));
    }

    /**
     * Proses repack terkunci oleh Kasir (lokasi = cabang kasir, target & hasil = dikunci ProductConversion, cost_price global tidak diubah).
     */
    public function kasirStore(Request $request)
    {
        $kasir = auth()->user();
        $myLocation = StockLocation::active()
            ->where('name', $kasir->branch)
            ->first();

        if (!$myLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi cabang Anda (' . ($kasir->branch ?? '-') . ') tidak ditemukan atau nonaktif. Hubungi Admin.',
            ], 422);
        }

        $validated = $request->validate([
            'conversion_id' => 'required|exists:product_conversions,id',
            'source_quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ]);

        $conversion = ProductConversion::with(['sourceProduct', 'targetProduct'])
            ->findOrFail((int) $validated['conversion_id']);

        if (!$conversion->sourceProduct || !$conversion->sourceProduct->is_active || !$conversion->targetProduct || !$conversion->targetProduct->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Produk sumber atau produk target sedang nonaktif dan tidak dapat di-repack.',
            ], 422);
        }

        $rate = (float) $conversion->conversion_rate;
        if ($rate <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Rasio konversi produk tidak valid. Hubungi Admin.',
            ], 422);
        }

        $sourceQty = round((float) $validated['source_quantity'], 4);
        $targetQty = round($sourceQty * $rate, 4);
        if ($targetQty <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Hasil kuantitas target terlalu kecil.',
            ], 422);
        }

        try {
            $repackLog = $this->stockService->repackProduct(
                $myLocation->id,
                $conversion->source_product_id,
                $sourceQty,
                [[
                    'target_product_id' => $conversion->target_product_id,
                    'target_quantity' => $targetQty,
                    'additional_packaging_cost' => 0,
                ]],
                $kasir->id,
                trim((string) ($validated['notes'] ?? '')) ?: 'Repack cabang oleh Kasir (' . $myLocation->name . ')',
                false
            );

            return response()->json([
                'success' => true,
                'message' => "Repack {$repackLog->repack_code} berhasil! -{$sourceQty} {$conversion->sourceProduct->price_unit} -> +{$targetQty} {$conversion->targetProduct->price_unit}.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * API Endpoint: Ambil daftar konversi untuk produk tertentu (AJAX).
     */
    public function getConversions(Product $product)
    {
        $conversions = ProductConversion::with('targetProduct')
            ->where('source_product_id', $product->id)
            ->get()
            ->map(fn($conv) => [
                'target_product_id'   => $conv->target_product_id,
                'target_product_name' => $conv->targetProduct->name,
                'target_unit'         => $conv->targetProduct->price_unit,
                'conversion_rate'     => $conv->conversion_rate,
            ]);

        return response()->json($conversions);
    }
}
