<?php

// routes/shop.php — Rute publik toko online Pusat Kurma
// Semua rute di sini TIDAK memerlukan autentikasi (publik)

use App\Http\Controllers\Shop\CatalogController;
use App\Http\Controllers\Shop\ShippingController;
use App\Http\Controllers\Shop\SitemapController;
use Illuminate\Support\Facades\Route;

// Sitemap XML dinamis (stateless & file-cached)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->withoutMiddleware('web')
    ->name('sitemap.xml');

Route::middleware('shop.enabled')->prefix('shop')->name('shop.')->group(function () {
    // Halaman katalog produk (Hybrid SSR)
    Route::get('/', [CatalogController::class, 'index'])->name('index');

    // Halaman kategori produk (SSR berbasis slug)
    Route::get('/kategori/{slug}', [CatalogController::class, 'category'])->name('category.show');

    // Halaman detail produk (SSR berbasis slug)
    Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('product.show');

    // Redirect 301 permanen dari URL legacy /shop/product/{id} ke /shop/produk/{slug}
    Route::get('/product/{product}', [CatalogController::class, 'legacyProductRedirect'])->name('product.legacy');

    // Halaman checkout formulir alamat pengiriman
    Route::get('/checkout', [CatalogController::class, 'checkout'])->name('checkout');

    // Endpoint legacy checkout/ongkir/kupon/referral dinonaktifkan karena alur pindah ke WhatsApp (0 beban DB/API)
    $legacyClosed = static fn () => response()->json([
        'success' => false,
        'message' => 'Silakan lanjutkan pemesanan dan cek ongkir langsung melalui WhatsApp admin.',
    ], 410);

    // Simpan pesanan WhatsApp ke tabel orders (ringan, tanpa payment gateway)
    Route::post('/checkout', [CatalogController::class, 'storeWhatsappOrder'])->name('checkout.store');
    Route::post('/promo/validate', [CatalogController::class, 'validateShopPromo'])->name('promo.validate');

    // Halaman status pembayaran / sukses order
    Route::get('/order/success/{order}', [CatalogController::class, 'orderSuccess'])->name('order.success');

    // ── Order Tracking ──────────────────────────────────────────
    Route::get('/track',  [\App\Http\Controllers\Shop\OrderTrackingController::class, 'show'])->name('track');
    Route::post('/track', [\App\Http\Controllers\Shop\OrderTrackingController::class, 'show'])->name('track.search')->middleware('throttle:20,1');

    // ── Ulasan Produk ───────────────────────────────────────────
    Route::get('/product/{product}/reviews', [\App\Http\Controllers\Shop\ReviewController::class, 'index'])->name('product.reviews');
    Route::post('/review', [\App\Http\Controllers\Shop\ReviewController::class, 'store'])->name('review.store')->middleware('throttle:5,1');

    // ── Kupon & Referral (Legacy Closed) ─────────────────────────
    Route::post('/coupon/apply', $legacyClosed)->name('coupon.apply');
    Route::post('/referral/apply', $legacyClosed)->name('referral.apply');

    // ── Hampers Builder ─────────────────────────────────────────
    Route::get('/hampers', [CatalogController::class, 'hampers'])->name('hampers');

    // ── Daftar Harga (Pricelist) Publik ─────────────────────────
    Route::get('/pricelist', [\App\Http\Controllers\PricelistController::class, 'shopIndex'])->name('pricelist');
    Route::get('/pricelist/pdf', [\App\Http\Controllers\PricelistController::class, 'shopPdf'])
        ->middleware('throttle:15,1')
        ->name('pricelist.pdf');

    // Halaman Informasi Statis (syarat legal toko online)
    Route::view('/terms',   'shop.terms')->name('terms');
    Route::view('/privacy', 'shop.privacy')->name('privacy');
    Route::view('/refund',  'shop.refund')->name('refund');
    Route::view('/about',   'shop.about')->name('about');


    // ── AJAX: Shipping / Ongkir (Legacy Closed) ──────────────────
    Route::get('/shipping/cities', $legacyClosed)->name('shipping.cities');
    Route::post('/shipping/cost', $legacyClosed)->name('shipping.cost');

    // ── AJAX: Chatbot / Asisten Rekomendasi ──────────────────────────
    Route::post('/chatbot/query', [\App\Http\Controllers\Shop\ChatbotController::class, 'query'])
        ->middleware('throttle:30,1')
        ->name('chatbot.query');
});

// Root redirect / handling status toko online
Route::get('/', function () {
    $shopEnabled = \App\Models\Setting::get('shop_enabled', '1');
    $envEnabled = env('ENABLE_SHOP', true);
    $isClosed = ($shopEnabled === '0' || $shopEnabled === 'false' || $shopEnabled === false || $envEnabled === false);

    if ($isClosed) {
        $notice = \App\Models\Setting::get('shop_maintenance_notice', 'Kami sedang melakukan pemeliharaan sistem & pembaruan stok berkala. Untuk pemesanan produk dan informasi kurma, silakan hubungi layanan WhatsApp kami.');
        $whatsapp = \App\Models\Setting::get('shop_whatsapp', '6281234567890');
        $shopName = \App\Models\Setting::get('shop_name', 'Pusat Kurma');
        $shopPhone = \App\Models\Setting::get('shop_phone', $whatsapp);

        return response()->view('shop.maintenance', compact('notice', 'whatsapp', 'shopName', 'shopPhone'), 503);
    }

    return redirect('/shop', 301);
})->name('home');
