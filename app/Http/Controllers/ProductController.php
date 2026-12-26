<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Product store request all: ', $request->all());
        \Illuminate\Support\Facades\Log::info('Product store request hasFile image: ' . ($request->hasFile('image') ? 'YES' : 'NO'));
        if ($request->hasFile('image')) {
            \Illuminate\Support\Facades\Log::info('Product store request file image mime: ' . $request->file('image')->getMimeType());
        }

        if (is_string($request->price_tiers)) {
            $priceTiers = json_decode($request->price_tiers, true);
            if (is_array($priceTiers)) {
                $request->merge(['price_tiers' => $priceTiers]);
            } else {
                $request->merge(['price_tiers' => null]);
            }
        }

        if (is_string($request->bundle_items)) {
            $bundleItems = json_decode($request->bundle_items, true);
            if (is_array($bundleItems)) {
                $request->merge(['bundle_items' => $bundleItems]);
            } else {
                $request->merge(['bundle_items' => null]);
            }
        }

        $isBundle = filter_var($request->is_bundle, FILTER_VALIDATE_BOOLEAN);
        $isDraft = filter_var($request->is_draft, FILTER_VALIDATE_BOOLEAN)
            || ($request->selling_price === null || $request->selling_price === '' || (int) $request->selling_price === 0);
        $isActive = $isDraft
            ? false
            : ($request->has('is_active') ? filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) : true);
        $isPointEligible = $request->has('is_point_eligible') ? filter_var($request->is_point_eligible, FILTER_VALIDATE_BOOLEAN) : true;
        $resellerPrice = ($request->reseller_price !== null && $request->reseller_price !== '') ? $request->reseller_price : null;
        $request->merge([
            'selling_price' => $isDraft ? 0 : $request->selling_price,
            'is_bundle' => $isBundle,
            'is_active' => $isActive,
            'is_active_in_shop' => $isDraft ? false : ($request->has('is_active_in_shop') ? filter_var($request->is_active_in_shop, FILTER_VALIDATE_BOOLEAN) : false),
            'is_point_eligible' => $isPointEligible,
            'reseller_price' => $resellerPrice,
        ]);

        if (empty($request->sku)) {
            $request->merge(['sku' => 'PK-' . strtoupper(substr(uniqid(), -6))]);
        }

        $validated = $request->validate([
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'cost_price' => 'required|integer|min:0',
            'selling_price' => $isDraft ? 'nullable|integer|min:0' : 'required|integer|min:1',
            'reseller_price' => 'nullable|integer|min:0',
            'price_unit' => 'required|string|in:gram,kg,pcs,pack,dus',
            'stock' => $isBundle ? 'nullable|numeric' : 'required|numeric|min:0',
            'weight_grams' => 'nullable|integer|min:1',
            'image' => 'nullable|image', // No max size limit, auto-compress is handled below
            'price_tiers' => 'nullable|array',
            'price_tiers.*.min_qty' => 'required|numeric|min:0',
            'price_tiers.*.max_qty' => 'nullable|numeric|min:0',
            'price_tiers.*.price' => 'required|integer|min:0',
            'is_bundle' => 'boolean',
            'is_active' => 'boolean',
            'is_active_in_shop' => 'boolean',
            'is_point_eligible' => 'boolean',
            'bundle_items' => $isBundle ? 'required|array|min:1' : 'nullable|array',
            'bundle_items.*.product_id' => 'required_with:bundle_items|exists:products,id',
            'bundle_items.*.quantity' => 'required_with:bundle_items|numeric|min:0.01',
        ]);
        // Default weight to 500g if not provided
        if (empty($validated['weight_grams'])) {
            $validated['weight_grams'] = 500;
        }
        if ($isDraft) {
            $validated['selling_price'] = 0;
            $validated['is_active'] = false;
            $validated['is_active_in_shop'] = false;
        }

        // Validasi: Harga jual tidak boleh di bawah harga modal (kecuali produk Draft menunggu harga jual)
        if (!$isDraft && $validated['selling_price'] < $validated['cost_price']) {
            return response()->json([
                'success' => false,
                'message' => 'Harga jual (Rp ' . number_format($validated['selling_price'], 0, ',', '.') . ') tidak boleh lebih rendah dari harga modal (Rp ' . number_format($validated['cost_price'], 0, ',', '.') . '). Mohon periksa kembali input harga modal/jual Anda.'
            ], 422);
        }


        if ($request->hasFile('image')) {
            $path = $this->compressAndStoreImage($request->file('image'));
            $validated['image_path'] = $path;
        }

        $product = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $isBundle, $isDraft) {
            if ($isBundle) {
                $validated['stock'] = 0.00;
            }

            $product = $isDraft
                ? \App\Models\ProductActivityLog::withContext(
                    'admin_product',
                    'Disimpan sebagai Draft (Menunggu Harga Jual dari Owner)',
                    fn () => Product::create($validated)
                )
                : Product::create($validated);

            if ($isBundle) {
                if (!empty($validated['bundle_items'])) {
                    foreach ($validated['bundle_items'] as $item) {
                        $product->bundleItems()->create([
                            'product_id' => $item['product_id'],
                            'quantity'   => $item['quantity'],
                        ]);
                    }
                }

                // Create 0 stock records for all active locations
                foreach (\App\Models\StockLocation::get() as $loc) {
                    \App\Models\ProductStock::create([
                        'product_id'  => $product->id,
                        'location_id' => $loc->id,
                        'stock'       => 0.00,
                    ]);
                }

                app(\App\Services\StockService::class)->syncGlobalStock($product);
            } else {
                $mainLocation = \App\Models\StockLocation::gudang()->first() ?? \App\Models\StockLocation::first();
                if ($mainLocation) {
                    \App\Models\ProductStock::create([
                        'product_id'  => $product->id,
                        'location_id' => $mainLocation->id,
                        'stock'       => $validated['stock'],
                    ]);

                    // Create 0 stock records for all other active locations
                    foreach (\App\Models\StockLocation::where('id', '!=', $mainLocation->id)->get() as $loc) {
                        \App\Models\ProductStock::create([
                            'product_id'  => $product->id,
                            'location_id' => $loc->id,
                            'stock'       => 0.00,
                        ]);
                    }

                    if ($validated['stock'] > 0) {
                        \App\Models\StockAdjustmentLog::create([
                            'product_id'      => $product->id,
                            'location_id'     => $mainLocation->id,
                            'type'            => 'initial',
                            'quantity_before' => 0,
                            'quantity_change' => $validated['stock'],
                            'quantity_after'  => $validated['stock'],
                            'created_by'      => auth()->id() ?? \App\Models\User::where('role', 'admin')->first()?->id ?? 1,
                            'notes'           => 'Inisialisasi stok produk baru',
                            'created_at'      => now(),
                        ]);
                    }
                }
            }

            $product->load(['bundleItems', 'productStocks']);
            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'Produk disimpan sebagai Draft (Menunggu Harga Jual). Belum tampil di Kasir & /shop.'
                : 'Produk berhasil ditambahkan!',
            'is_draft' => $isDraft,
            'product' => $product
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        \Illuminate\Support\Facades\Log::info('Product update request all: ', $request->all());
        \Illuminate\Support\Facades\Log::info('Product update request hasFile image: ' . ($request->hasFile('image') ? 'YES' : 'NO'));
        if ($request->hasFile('image')) {
            \Illuminate\Support\Facades\Log::info('Product update request file image mime: ' . $request->file('image')->getMimeType());
        }

        if (is_string($request->price_tiers)) {
            $priceTiers = json_decode($request->price_tiers, true);
            if (is_array($priceTiers)) {
                $request->merge(['price_tiers' => $priceTiers]);
            } else {
                $request->merge(['price_tiers' => null]);
            }
        }

        if (is_string($request->bundle_items)) {
            $bundleItems = json_decode($request->bundle_items, true);
            if (is_array($bundleItems)) {
                $request->merge(['bundle_items' => $bundleItems]);
            } else {
                $request->merge(['bundle_items' => null]);
            }
        }
        $isBundle = filter_var($request->is_bundle, FILTER_VALIDATE_BOOLEAN);
        $isDraft = filter_var($request->is_draft, FILTER_VALIDATE_BOOLEAN)
            || ($request->selling_price === null || $request->selling_price === '' || (int) $request->selling_price === 0);
        $isActive = $isDraft
            ? false
            : ($request->has('is_active') ? filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) : $product->is_active);
        $isPointEligible = $request->has('is_point_eligible')
            ? filter_var($request->is_point_eligible, FILTER_VALIDATE_BOOLEAN)
            : (bool) ($product->is_point_eligible ?? true);
        $resellerPrice = ($request->reseller_price !== null && $request->reseller_price !== '') ? $request->reseller_price : null;
        $request->merge([
            'selling_price' => $isDraft ? 0 : $request->selling_price,
            'is_bundle' => $isBundle,
            'is_active' => $isActive,
            'is_point_eligible' => $isPointEligible,
            'reseller_price' => $resellerPrice,
        ]);

        if (empty($request->sku)) {
            $request->merge(['sku' => $product->sku ?: 'PK-' . strtoupper(substr(uniqid(), -6))]);
        }

        $validated = $request->validate([
            'sku' => ['required', 'string', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'cost_price' => 'required|integer|min:0',
            'selling_price' => $isDraft ? 'nullable|integer|min:0' : 'required|integer|min:1',
            'reseller_price' => 'nullable|integer|min:0',
            'price_unit' => 'required|string|in:gram,kg,pcs,pack,dus',
            'stock' => $isBundle ? 'nullable|numeric' : 'required|numeric|min:0',
            'weight_grams' => 'nullable|integer|min:1',
            'image' => 'nullable|image', // No max size limit, auto-compress is handled below
            'price_tiers' => 'nullable|array',
            'price_tiers.*.min_qty' => 'required|numeric|min:0',
            'price_tiers.*.max_qty' => 'nullable|numeric|min:0',
            'price_tiers.*.price' => 'required|integer|min:0',
            'is_bundle' => 'boolean',
            'is_active' => 'boolean',
            'is_point_eligible' => 'boolean',
            'bundle_items' => $isBundle ? 'required|array|min:1' : 'nullable|array',
            'bundle_items.*.product_id' => 'required_with:bundle_items|exists:products,id',
            'bundle_items.*.quantity' => 'required_with:bundle_items|numeric|min:0.01',
        ]);

        // Default weight to 500g if not provided
        if (empty($validated['weight_grams'])) {
            $validated['weight_grams'] = 500;
        }
        if ($isDraft) {
            $validated['selling_price'] = 0;
            $validated['is_active'] = false;
            $validated['is_active_in_shop'] = false;
        }

        // Validasi: Harga jual tidak boleh di bawah harga modal (kecuali produk Draft)
        if (!$isDraft && $validated['selling_price'] < $validated['cost_price']) {
            return response()->json([
                'success' => false,
                'message' => 'Harga jual (Rp ' . number_format($validated['selling_price'], 0, ',', '.') . ') tidak boleh lebih rendah dari harga modal (Rp ' . number_format($validated['cost_price'], 0, ',', '.') . '). Mohon periksa kembali input harga modal/jual Anda.'
            ], 422);
        }


        if ($request->hasFile('image')) {
            // Delete old image if exists from physical public/storage folder
            if ($product->image_path) {
                $oldPath = public_path('storage/' . $product->image_path);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            
            $path = $this->compressAndStoreImage($request->file('image'));
            $validated['image_path'] = $path;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($product, $validated, $isBundle, $isDraft) {
            if ($isBundle) {
                $validated['stock'] = 0.00;
            }

            if ($isDraft) {
                \App\Models\ProductActivityLog::withContext(
                    'admin_product',
                    'Produk disimpan sebagai Draft (menunggu harga jual dari Owner)',
                    fn () => $product->update($validated)
                );
            } else {
                $product->update($validated);
            }

            if ($isBundle) {
                // Delete existing bundle items and recreate
                $product->bundleItems()->delete();
                if (!empty($validated['bundle_items'])) {
                    foreach ($validated['bundle_items'] as $item) {
                        $product->bundleItems()->create([
                            'product_id' => $item['product_id'],
                            'quantity'   => $item['quantity'],
                        ]);
                    }
                }

                // Ensure all locations have 0 physical stock for this bundle
                foreach (\App\Models\ProductStock::where('product_id', $product->id)->get() as $ps) {
                    $ps->update(['stock' => 0.00]);
                }

                // Re-sync global stock
                app(\App\Services\StockService::class)->syncGlobalStock($product);
            } else {
                // Clear bundle items if it was a bundle before
                $product->bundleItems()->delete();

                $mainLocation = \App\Models\StockLocation::gudang()->first() ?? \App\Models\StockLocation::first();
                if ($mainLocation) {
                    $otherLocationsStock = \App\Models\ProductStock::where('product_id', $product->id)
                        ->where('location_id', '!=', $mainLocation->id)
                        ->sum('stock');

                    $newMainStock = max(0, $validated['stock'] - $otherLocationsStock);

                    $ps = \App\Models\ProductStock::getOrCreate($product->id, $mainLocation->id);
                    $before = $ps->stock;
                    $change = $newMainStock - $before;

                    if ($change != 0) {
                        $ps->stock = $newMainStock;
                        $ps->save();

                        \App\Models\StockAdjustmentLog::create([
                            'product_id'      => $product->id,
                            'location_id'     => $mainLocation->id,
                            'type'            => 'adjustment',
                            'quantity_before' => $before,
                            'quantity_change' => $change,
                            'quantity_after'  => $newMainStock,
                            'created_by'      => auth()->id() ?? \App\Models\User::where('role', 'admin')->first()?->id ?? 1,
                            'notes'           => 'Koreksi total stok dari edit produk',
                            'created_at'      => now(),
                        ]);
                    }

                    // Ensure other locations have records if they don't exist
                    foreach (\App\Models\StockLocation::where('id', '!=', $mainLocation->id)->get() as $loc) {
                        \App\Models\ProductStock::firstOrCreate(
                            ['product_id' => $product->id, 'location_id' => $loc->id],
                            ['stock' => 0.00]
                        );
                    }

                    // Re-sync global stock to make sure it's fully accurate
                    app(\App\Services\StockService::class)->syncGlobalStock($product);
                }
            }
        });

        $product->refresh()->load(['bundleItems', 'productStocks']);

        return response()->json([
            'success' => true,
            'message' => $isDraft
                ? 'Produk diperbarui sebagai Draft (Menunggu Harga Jual).'
                : 'Produk berhasil diperbarui!',
            'is_draft' => $isDraft,
            'product' => $product
        ]);
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image if exists from physical public/storage folder
        if ($product->image_path) {
            $oldPath = public_path('storage/' . $product->image_path);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!'
        ]);
    }

    /**
     * Toggle status aktif/nonaktif produk secara instan via AJAX.
     */
    public function toggleActive(Request $request, Product $product)
    {
        $newStatus = $request->has('is_active') 
            ? filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN) 
            : !$product->is_active;

        // Pengaman Draft: cegah produk tanpa harga jual (atau harga jual < modal) teraktifkan ke Kasir
        if ($newStatus && ((int) $product->selling_price <= 0 || (int) $product->selling_price < (int) $product->cost_price)) {
            return response()->json([
                'success' => false,
                'is_draft' => true,
                'message' => 'Produk "' . $product->name . '" masih berstatus Draft / harga jual belum valid (Rp ' . number_format((int) $product->selling_price, 0, ',', '.') . '). Isi harga jual terlebih dahulu sebelum mengaktifkan!',
            ], 422);
        }

        $product->update(['is_active' => $newStatus]);

        return response()->json([
            'success'   => true,
            'message'   => 'Status produk "' . $product->name . '" berhasil diubah menjadi ' . ($newStatus ? 'Aktif' : 'Nonaktif') . '.',
            'is_active' => (bool) $product->is_active,
            'product'   => $product,
        ]);
    }

    /**
     * Set harga jual cepat untuk produk Draft & opsional langsung aktifkan ke Kasir/Shop.
     */
    public function quickSetPrice(Request $request, Product $product)
    {
        $validated = $request->validate([
            'selling_price'  => 'required|integer|min:1',
            'reseller_price' => 'nullable|integer|min:0',
            'activate'       => 'nullable|boolean',
            'activate_shop'  => 'nullable|boolean',
        ]);

        if ((int) $validated['selling_price'] < (int) $product->cost_price) {
            return response()->json([
                'success' => false,
                'message' => 'Harga jual (Rp ' . number_format((int) $validated['selling_price'], 0, ',', '.') . ') tidak boleh lebih rendah dari harga modal (Rp ' . number_format((int) $product->cost_price, 0, ',', '.') . ').',
            ], 422);
        }

        $activate     = $request->has('activate') ? $request->boolean('activate') : true;
        $activateShop = $request->boolean('activate_shop');

        $updates = [
            'selling_price' => (int) $validated['selling_price'],
            'is_active'     => $activate,
        ];
        if (array_key_exists('reseller_price', $validated) && $validated['reseller_price'] !== null && $validated['reseller_price'] !== '') {
            $updates['reseller_price'] = (int) $validated['reseller_price'];
        }
        if ($activateShop && $activate) {
            $updates['is_active_in_shop'] = true;
        }

        \App\Models\ProductActivityLog::withContext(
            'admin_product',
            'Penetapan harga jual dari antrean Draft produk',
            fn () => $product->update($updates)
        );

        $product->load(['bundleItems', 'productStocks']);

        return response()->json([
            'success' => true,
            'message' => 'Harga jual "' . $product->name . '" ditetapkan ke Rp ' . number_format((int) $product->selling_price, 0, ',', '.') . ($activate ? ' & produk kini AKTIF!' : '.'),
            'product' => $product,
        ]);
    }

    /**
     * Simpan nomor WhatsApp Owner untuk pengiriman laporan produk Draft.
     */
    public function saveOwnerWhatsapp(Request $request)
    {
        $request->validate([
            'owner_whatsapp' => 'nullable|string|max:30',
        ]);

        $digits = preg_replace('/\D+/', '', (string) $request->input('owner_whatsapp', ''));
        if ($digits !== '' && str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        \App\Models\Setting::set('owner_whatsapp', $digits);

        return response()->json([
            'success'        => true,
            'owner_whatsapp' => $digits,
            'message'        => $digits !== ''
                ? 'Nomor WhatsApp Owner berhasil disimpan (' . $digits . ').'
                : 'Nomor WhatsApp Owner dikosongkan (akan pilih kontak manual di WhatsApp).',
        ]);
    }

    /**
     * Display the fast product photo upload page.
     */
    public function fastUploadPage(Request $request)
    {
        $search   = $request->input('search', '');
        $filter   = $request->input('filter', 'no_photo'); // all | no_photo | has_photo
        $category = $request->input('category', '');
        $shopOnly = $request->boolean('shop_only');

        $query = Product::query();

        if ($shopOnly) {
            $query->where('is_active', true)->where('is_active_in_shop', true);
        }

        if ($filter === 'no_photo') {
            $query->where(function ($q) {
                $q->whereNull('image_path')->orWhere('image_path', '');
            });
        } elseif ($filter === 'has_photo') {
            $query->whereNotNull('image_path')->where('image_path', '<>', '');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($category && $category !== 'Semua') {
            $query->where('category', $category);
        }

        $products   = $query->orderBy('name')->paginate(16)->withQueryString();
        $categories = \App\Models\Category::select('id', 'name')->get();

        return view('admin.fast-upload-photos', compact('products', 'categories', 'search', 'filter', 'category', 'shopOnly'));
    }

    /**
     * Upload (and optionally Gemini-AI-rebuild) a product photo via AJAX.
     * POST /admin/products/{product}/upload-photo
     */
    public function uploadPhoto(Request $request, Product $product)
    {
        $request->validate([
            'image'      => 'required|image|max:20480',
            'rebuild_ai' => 'nullable',
        ]);

        $useAI = filter_var($request->input('rebuild_ai', false), FILTER_VALIDATE_BOOLEAN);

        // Delete old image if exists
        if ($product->image_path) {
            $oldPath = public_path('storage/' . $product->image_path);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        if ($useAI) {
            try {
                $imagePath = $this->geminiRebuildAndStore($request->file('image'), $product);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gemini AI rebuild failed: ' . $e->getMessage());
                // Graceful fallback: compress original image if AI fails
                $imagePath = $this->compressAndStoreImage($request->file('image'));
            }
        } else {
            $imagePath = $this->compressAndStoreImage($request->file('image'));
        }

        \App\Models\ProductActivityLog::withContext(
            'fast_upload',
            $useAI ? 'Rebuild foto produk dengan Gemini AI' : 'Unggah foto dari Fast Upload',
            fn () => $product->update(['image_path' => $imagePath])
        );

        return response()->json([
            'success'    => true,
            'message'    => $useAI ? 'Foto berhasil di-rebuild dengan Gemini AI!' : 'Foto berhasil diunggah!',
            'image_url'  => '/storage/' . $imagePath,
            'image_path' => $imagePath,
        ]);
    }

    /**
     * Analyze the uploaded image using Gemini AI vision, generate an optimized
     * product photo prompt, then fetch a studio-quality image from Pollinations.ai.
     */
    private function geminiRebuildAndStore($file, Product $product): string
    {
        $geminiKey   = config('services.gemini.key');
        $geminiModel = config('services.gemini.model', 'gemini-2.5-flash');

        if (empty($geminiKey)) {
            throw new \Exception('GEMINI_API_KEY belum dikonfigurasi. Silakan isi GEMINI_API_KEY pada file .env Anda.');
        }

        // ---------------------------------------------------------------
        // Step 1: Send image to Gemini to get an AI-optimized photo prompt
        // ---------------------------------------------------------------
        $imageBase64 = base64_encode(file_get_contents($file->getRealPath()));
        $imageMime   = $file->getMimeType();

        $geminiPrompt = "You are a professional product photography prompt engineer. "
            . "Analyze this product image. The product name is: '{$product->name}' (category: {$product->category}). "
            . "Generate a single, highly detailed, studio-quality text-to-image prompt in English "
            . "that will produce a premium, clean, white-background product photo of this item. "
            . "Describe: lighting (soft studio lighting), camera angle, background (clean white or warm beige), "
            . "product presentation (arranged neatly on surface), and relevant props. "
            . "Output ONLY the prompt text. No explanations. Max 200 words.";

        $geminiPayload = [
            'contents' => [[
                'parts' => [
                    ['text' => $geminiPrompt],
                    [
                        'inline_data' => [
                            'mime_type' => $imageMime,
                            'data'      => $imageBase64,
                        ],
                    ],
                ],
            ]],
            'generationConfig' => [
                'temperature'     => 0.4,
                'maxOutputTokens' => 300,
            ],
        ];

        $candidateModels = array_values(array_unique(array_filter([
            $geminiModel,
            'gemini-2.5-flash',
            'gemini-3.8-flash',
        ])));

        $geminiResponse = null;
        $geminiHttpCode = 0;
        $lastErrMsg     = '';

        foreach ($candidateModels as $currentModel) {
            $geminiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$currentModel}:generateContent?key={$geminiKey}";

            $ch = curl_init($geminiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($geminiPayload),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);
            $geminiResponse = curl_exec($ch);
            $geminiHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr        = curl_error($ch);
            curl_close($ch);

            if ($geminiHttpCode === 200 && $geminiResponse) {
                break;
            }

            $lastErrMsg = $geminiResponse
                ? (json_decode($geminiResponse, true)['error']['message'] ?? $geminiResponse)
                : ($curlErr ?: "Koneksi ke model {$currentModel} gagal.");

            if ($geminiHttpCode === 404 || $geminiHttpCode === 0) {
                \Illuminate\Support\Facades\Log::warning("[GeminiAI Image Prompt] Model {$currentModel} HTTP {$geminiHttpCode} ({$lastErrMsg}). Mencoba fallback...");
                continue;
            }

            break;
        }

        if ($geminiHttpCode !== 200 || !$geminiResponse) {
            throw new \Exception("Gemini API error (HTTP {$geminiHttpCode}): " . $lastErrMsg);
        }

        $geminiData  = json_decode($geminiResponse, true);
        $imagePrompt = trim($geminiData['candidates'][0]['content']['parts'][0]['text'] ?? '');

        if (empty($imagePrompt)) {
            throw new \Exception('Gemini returned an empty prompt.');
        }

        \Illuminate\Support\Facades\Log::info('[GeminiAI] Prompt for "' . $product->name . '": ' . $imagePrompt);

        // ---------------------------------------------------------------
        // Step 2: Generate a studio product photo using Pollinations.ai
        // ---------------------------------------------------------------
        $encodedPrompt   = urlencode($imagePrompt . ', product photography, studio, isolated on white background, ultra sharp, 4k');
        $seed            = rand(1, 99999);
        $pollinationsUrl = "https://image.pollinations.ai/prompt/{$encodedPrompt}?width=800&height=800&seed={$seed}&nologo=true&enhance=true&model=flux";

        $ch = curl_init($pollinationsUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 90,
        ]);
        $imageData     = curl_exec($ch);
        $imageHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($imageHttpCode !== 200 || !$imageData || strlen($imageData) < 5000) {
            throw new \Exception("Pollinations.ai error (HTTP {$imageHttpCode}). Response too small.");
        }

        // ---------------------------------------------------------------
        // Step 3: Save the generated image to public/storage/products
        // ---------------------------------------------------------------
        $targetDir = public_path('storage/products');
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = 'products/ai_' . uniqid() . '.jpg';
        $fullPath = public_path('storage/' . $filename);
        file_put_contents($fullPath, $imageData);

        return $filename;
    }

    /**
     * Compress, auto-resize and save the uploaded product photo.
     * Reduces phone camera images (often 5MB+) to highly compressed, crisp JPEGs (~100KB).
     * Features graceful fallback if GD extension is not loaded or missing.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @return string  Relative storage path
     */
    private function compressAndStoreImage($file)
    {
        // Graceful GD Fallback: If GD extension is not loaded or crucial functions are missing,
        // save directly to public/storage/products to avoid symlink issues on shared hosting
        if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor')) {
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            // Ensure public/storage/products exists
            $targetDir = public_path('storage/products');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            return 'products/' . $filename;
        }

        $mime = $file->getMimeType();
        $source = null;

        // Load image resource from file path based on format and availability
        if (($mime === 'image/jpeg' || $mime === 'image/jpg') && function_exists('imagecreatefromjpeg')) {
            $source = @imagecreatefromjpeg($file->getRealPath());
        } elseif ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
            $source = @imagecreatefrompng($file->getRealPath());
        } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
            $source = @imagecreatefromwebp($file->getRealPath());
        } elseif ($mime === 'image/gif' && function_exists('imagecreatefromgif')) {
            $source = @imagecreatefromgif($file->getRealPath());
        }

        // Fallback: If loader fails to parse resource, store standard file directly in public/storage
        if (!$source) {
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $targetDir = public_path('storage/products');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            return 'products/' . $filename;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        
        // Auto-Resize if dimensions exceed mobile-optimal boundary (800px max)
        // Phone screens rarely exceed 1080px — 800px looks crisp and is ~50% smaller than 1200px
        $maxDimension = 800;
        if ($width > $maxDimension || $height > $maxDimension) {
            if ($width > $height) {
                $newWidth = $maxDimension;
                $newHeight = round(($height / $width) * $maxDimension);
            } else {
                $newHeight = $maxDimension;
                $newWidth = round(($width / $height) * $maxDimension);
            }
            $target = imagecreatetruecolor($newWidth, $newHeight);
            
            // Handle transparent PNG backgrounds (fill with white)
            $white = imagecolorallocate($target, 255, 255, 255);
            imagefill($target, 0, 0, $white);
            
            imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($source);
            $source = $target;
        } else {
            // Clean up PNG background for non-resizes
            $target = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($target, 255, 255, 255);
            imagefill($target, 0, 0, $white);
            imagecopy($target, $source, 0, 0, 0, 0, $width, $height);
            imagedestroy($source);
            $source = $target;
        }

        // Generate unique name and local storage destination path inside public/storage
        $filename = 'products/' . uniqid() . '.jpg';
        $fullPath = public_path('storage/' . $filename);

        // Ensure directories are dynamically created
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        // Save JPEG with 75% quality (optimal quality/size ratio)
        imagejpeg($source, $fullPath, 75);
        imagedestroy($source);

        return $filename;
    }
}
