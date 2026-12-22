<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use App\Models\StockLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PromoController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('promos');
        $promos = $tableReady
            ? Promo::with('products:id,name,sku,selling_price,price_unit')->orderByDesc('is_active')->orderByDesc('id')->get()
            : collect();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'category', 'selling_price', 'price_unit']);

        $categories = $products->pluck('category')->filter()->unique()->sort()->values();
        $branches = StockLocation::where('is_active', true)->orderBy('name')->pluck('name')->values();

        return view('admin.promos.index', compact('tableReady', 'promos', 'products', 'categories', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePromo($request);

        $promo = Promo::create($validated['data']);
        if ($validated['data']['target_type'] === 'product') {
            $promo->products()->sync($validated['product_ids']);
        }

        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $promo->name . '" berhasil dibuat.');
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $this->validatePromo($request, $promo->id);

        $promo->update($validated['data']);
        $promo->products()->sync($validated['data']['target_type'] === 'product' ? $validated['product_ids'] : []);

        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $promo->name . '" berhasil diperbarui.');
    }

    public function toggle(Promo $promo)
    {
        $promo->update(['is_active' => !$promo->is_active]);
        return redirect()->route('admin.promos.index')->with('success', 'Status promo diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $name = $promo->name;
        $promo->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Promo "' . $name . '" dihapus.');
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
            'discount_type' => 'required|in:percent,fixed,buy_x_get_y',
            'discount_value' => 'nullable|integer|min:0|max:100000000',
            'buy_qty' => 'nullable|integer|min:1|max:100',
            'get_qty' => 'nullable|integer|min:1|max:50',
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

        return [
            'data' => [
                'name' => trim($validated['name']),
                'code' => $rawCode !== '' ? $rawCode : null,
                'scope' => $validated['scope'],
                'target_type' => $rawCode !== '' ? 'all' : $validated['target_type'],
                'target_category' => $validated['target_type'] === 'category' ? ($validated['target_category'] ?? null) : null,
                'discount_type' => $discountType,
                'discount_value' => $discountType === 'buy_x_get_y' ? 0 : (int) ($validated['discount_value'] ?? 0),
                'buy_qty' => $discountType === 'buy_x_get_y' ? (int) ($validated['buy_qty'] ?? 2) : null,
                'get_qty' => $discountType === 'buy_x_get_y' ? (int) ($validated['get_qty'] ?? 1) : null,
                'max_discount' => !empty($validated['max_discount']) ? (int) $validated['max_discount'] : null,
                'min_purchase' => (int) ($validated['min_purchase'] ?? 0),
                'branch' => trim((string) ($validated['branch'] ?? '')) ?: null,
                'exclude_wholesale' => $request->boolean('exclude_wholesale', true),
                'exclude_loyalty_points' => $request->boolean('exclude_loyalty_points', true),
                'start_at' => $validated['start_at'] ?? null,
                'end_at' => $validated['end_at'] ?? null,
                'usage_limit' => !empty($validated['usage_limit']) ? (int) $validated['usage_limit'] : null,
                'is_active' => $request->boolean('is_active', true),
            ],
            'product_ids' => array_map('intval', $validated['product_ids'] ?? []),
        ];
    }
}
