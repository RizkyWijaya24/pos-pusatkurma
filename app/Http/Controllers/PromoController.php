<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use App\Models\StockLocation;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PromoController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('promos');
        if ($tableReady) {
            $this->ensureFreeGiftSchemaReady();
        }
        $freeGiftReady = $tableReady && Schema::hasColumn('promos', 'gift_allow_multiple');
        $promos = $tableReady
            ? Promo::with('products:id,name,sku,selling_price,price_unit')->orderByDesc('is_active')->orderByDesc('id')->get()
            : collect();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'category', 'selling_price', 'price_unit']);

        $categories = $products->pluck('category')->filter()->unique()->sort()->values();
        $branches = StockLocation::where('is_active', true)->orderBy('name')->pluck('name')->values();

        return view('admin.promos.index', compact('tableReady', 'freeGiftReady', 'promos', 'products', 'categories', 'branches'));
    }

    public function store(Request $request)
    {
        $this->ensureFreeGiftSchemaReady();
        $validated = $this->validatePromo($request);

        try {
            $promo = Promo::create($validated['data']);
            if ($validated['data']['target_type'] === 'product') {
                $promo->products()->sync($validated['product_ids']);
            }
            \App\Support\PosCache::flushProducts();
        } catch (QueryException $e) {
            return $this->handlePromoQueryException($e, 'menyimpan');
        }

        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $promo->name . '" berhasil dibuat.');
    }

    public function update(Request $request, Promo $promo)
    {
        $this->ensureFreeGiftSchemaReady();
        $validated = $this->validatePromo($request, $promo->id);

        try {
            $promo->update($validated['data']);
            $promo->products()->sync($validated['data']['target_type'] === 'product' ? $validated['product_ids'] : []);
            \App\Support\PosCache::flushProducts();
        } catch (QueryException $e) {
            return $this->handlePromoQueryException($e, 'memperbarui');
        }

        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $promo->name . '" berhasil diperbarui.');
    }

    public function toggle(Promo $promo)
    {
        try {
            $promo->update(['is_active' => !$promo->is_active]);
        } catch (QueryException $e) {
            return $this->handlePromoQueryException($e, 'mengubah status');
        }

        return redirect()->route('admin.promos.index')->with('success', 'Status promo diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $name = $promo->name;
        try {
            $promo->delete();
        } catch (QueryException $e) {
            return $this->handlePromoQueryException($e, 'menghapus');
        }

        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $name . '" dihapus.');
    }

    private function handlePromoQueryException(QueryException $e, string $action)
    {
        $msg = $e->getMessage();
        Log::error("Promo {$action} QueryException: {$msg}");

        $isMigrationNeeded = str_contains($msg, 'Data truncated')
            || str_contains($msg, 'Unknown column')
            || str_contains($msg, 'Base table or view not found')
            || str_contains($msg, 'no such table')
            || str_contains($msg, 'no such column')
            || str_contains($msg, 'CHECK constraint');

        $friendly = $isMigrationNeeded
            ? 'Database promo belum dimigrasi ke versi terbaru. Jalankan "php artisan migrate --force" di server/terminal (atau lewat menu Kesehatan & Self-Repair), lalu coba lagi.'
            : 'Gagal ' . $action . ' promo ke database. Silakan cek kembali isian atau coba beberapa saat lagi.';

        return redirect()->route('admin.promos.index')
            ->withInput()
            ->with('error', $friendly);
    }

    /**
     * Pastikan kolom discount_type sudah VARCHAR(30) dan gift_allow_multiple tersedia
     * agar tidak gagal 'Data truncated for column discount_type' meskipun lupa menjalankan migrate.
     */
    private function ensureFreeGiftSchemaReady(): void
    {
        try {
            if (!Schema::hasTable('promos')) {
                return;
            }
            if (!Schema::hasColumn('promos', 'gift_allow_multiple')) {
                if (DB::getDriverName() === 'mysql') {
                    DB::statement("ALTER TABLE `promos` MODIFY COLUMN `discount_type` VARCHAR(30) NOT NULL DEFAULT 'percent'");
                }
                Schema::table('promos', function (Blueprint $table) {
                    $table->boolean('gift_allow_multiple')->default(false)->after('get_qty');
                });
            }
        } catch (\Throwable) {
            // Abaikan jika user DB tidak punya izin ALTER; tetap ditangani via php artisan migrate
        }
    }

    private function validatePromo(Request $request, ?int $ignoreId = null): array
    {
        $codeRule = 'nullable|string|max:60|unique:promos,code' . ($ignoreId ? ',' . $ignoreId : '');
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => $codeRule,
            'scope' => 'required|in:both,pos,shop',
            'target_type' => 'required|in:all,category,product',
            'target_category' => 'nullable|string|max:100',
            'discount_type' => 'required|in:percent,fixed,buy_x_get_y,free_gift',
            'discount_value' => 'nullable|integer|min:0|max:100000000',
            'buy_qty' => 'nullable|integer|min:1|max:100',
            'get_qty' => 'nullable|integer|min:1|max:100000',
            'max_discount' => 'nullable|integer|min:0|max:100000000',
            'min_purchase' => 'nullable|integer|min:0|max:100000000',
            'branch' => 'nullable|string|max:100',
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
            'usage_limit' => 'nullable|integer|min:1|max:1000000',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'integer|exists:products,id',
        ]);

        $rawCode = strtoupper(trim((string) ($validated['code'] ?? '')));
        $discountType = $validated['discount_type'];
        $isFreeGift = $discountType === 'free_gift';
        $productIds = array_values(array_unique(array_map('intval', $validated['product_ids'] ?? [])));

        if ($isFreeGift) {
            if ((int) ($validated['min_purchase'] ?? 0) <= 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'min_purchase' => 'Minimal belanja wajib diisi (contoh: 450000) untuk promo Hadiah Produk Gratis.',
                ]);
            }
            if (empty($productIds)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'product_ids' => 'Pilih minimal 1 produk hadiah gratis yang akan diberikan ke pembeli.',
                ]);
            }
        }

        $resolvedTargetType = $isFreeGift
            ? 'product'
            : ($rawCode !== '' ? 'all' : $validated['target_type']);

        $data = [
            'name' => trim($validated['name']),
            'code' => $isFreeGift ? null : ($rawCode !== '' ? $rawCode : null),
            'scope' => $validated['scope'],
            'target_type' => $resolvedTargetType,
            'target_category' => $resolvedTargetType === 'category' ? ($validated['target_category'] ?? null) : null,
            'discount_type' => $discountType,
            'discount_value' => in_array($discountType, ['buy_x_get_y', 'free_gift'], true) ? 0 : (int) ($validated['discount_value'] ?? 0),
            'buy_qty' => $discountType === 'buy_x_get_y' ? (int) ($validated['buy_qty'] ?? 2) : null,
            'get_qty' => in_array($discountType, ['buy_x_get_y', 'free_gift'], true) ? max(1, (int) ($validated['get_qty'] ?? 1)) : null,
            'max_discount' => !empty($validated['max_discount']) ? (int) $validated['max_discount'] : null,
            'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
            'branch' => trim((string) ($validated['branch'] ?? '')) ?: null,
            'exclude_wholesale' => $request->boolean('exclude_wholesale', true),
            'exclude_loyalty_points' => $request->boolean('exclude_loyalty_points', true),
            'start_at' => $validated['start_at'] ?? null,
            'end_at' => $validated['end_at'] ?? null,
            'usage_limit' => !empty($validated['usage_limit']) ? (int) $validated['usage_limit'] : null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if (Schema::hasColumn('promos', 'gift_allow_multiple')) {
            $data['gift_allow_multiple'] = $isFreeGift ? $request->boolean('gift_allow_multiple', false) : false;
        }

        return [
            'data' => $data,
            'product_ids' => $productIds,
        ];
    }
}
