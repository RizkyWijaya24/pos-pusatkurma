<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        // Jika sudah login, lempar ke dashboard sesuai role masing-masing
        return redirect('/' . auth()->user()->role . '/dashboard');
    }
    // Jika belum login, langsung lempar ke halaman login toko kurma
    return redirect()->route('login');
});

// Redirect otomatis dari halaman shop dinonaktifkan agar halaman shop bisa diakses
// Route::any('/shop/{any?}', function () {
//     return redirect('/');
// })->where('any', '.*');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isKasir()) {
        return redirect()->route('kasir.dashboard');
    } elseif ($user->isOwner()) {
        return redirect()->route('owner.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notification routes
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');

    // Kasir routes (Accessible by kasir and admin)
    Route::middleware('role:kasir,admin')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'kasir'])->name('dashboard');
        Route::get('/products-sync', [\App\Http\Controllers\DashboardController::class, 'kasirProductsSync'])->name('products.sync');
        Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/export', [\App\Http\Controllers\TransactionController::class, 'exportKasir'])->name('transactions.export');
        Route::post('/transactions', [\App\Http\Controllers\TransactionController::class, 'store'])->name('transactions.store');
        Route::post('/promo/validate', [\App\Http\Controllers\TransactionController::class, 'validateKasirPromo'])->name('promo.validate');
        Route::post('/transactions/{transaction}/installments', [\App\Http\Controllers\TransactionController::class, 'kasirStoreInstallment'])->name('transactions.installment');
        Route::get('/transactions/{transaction}/print', [\App\Http\Controllers\TransactionController::class, 'print'])->name('transactions.print');

        // Expense management routes
        Route::post('/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');

        // ── Kasir: Request Stok Barang ──────────────────────────
        Route::get('/stock-request', [\App\Http\Controllers\StockTransferController::class, 'kasirRequestPage'])->name('stock-request');
        Route::post('/stock-request', [\App\Http\Controllers\StockTransferController::class, 'kasirRequestStore'])->name('stock-request.store');
        Route::post('/stock-request/{stockTransfer}/cancel', [\App\Http\Controllers\StockTransferController::class, 'cancel'])->name('stock-request.cancel');

        // ── Kasir: Repack / Pecah Stok Terkunci ──────────────────
        Route::get('/repack', [\App\Http\Controllers\RepackController::class, 'kasirPage'])->name('repack.index');
        Route::post('/repack', [\App\Http\Controllers\RepackController::class, 'kasirStore'])->name('repack.store');

        // ── Kasir: Member & Loyalty (WA-First) ──────────────────
        Route::get('/members/search', [\App\Http\Controllers\MemberController::class, 'search'])->name('members.search');
        Route::post('/members/quick-store', [\App\Http\Controllers\MemberController::class, 'quickStore'])->name('members.quick-store');
    });

    // Admin routes (Accessible by admin and owner)
    Route::middleware('role:admin,owner')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'admin'])->name('dashboard');

        // Wholesale Order Routes
        Route::get('/wholesale-price-memory', [\App\Http\Controllers\TransactionController::class, 'getWholesalePriceMemory'])->name('wholesale.price-memory');
        Route::post('/wholesale-transactions', [\App\Http\Controllers\TransactionController::class, 'storeWholesale'])->name('wholesale-transactions.store');
        Route::get('/wholesale-transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'showWholesale'])->name('wholesale-transactions.show');
        Route::put('/wholesale-transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'updateWholesale'])->name('wholesale-transactions.update');
        Route::get('/wholesale-transactions/{transaction}/print', [\App\Http\Controllers\TransactionController::class, 'printWholesale'])->name('wholesale-transactions.print');
        Route::post('/transactions/{transaction}/mark-as-paid', [\App\Http\Controllers\TransactionController::class, 'markAsPaid'])->name('transactions.mark-as-paid');
        Route::get('/receivables', [\App\Http\Controllers\TransactionController::class, 'getReceivables'])->name('receivables.index');
        Route::post('/receivables/manual', [\App\Http\Controllers\TransactionController::class, 'storeManualReceivable'])->name('receivables.store-manual');
        Route::get('/receivables/history', [\App\Http\Controllers\TransactionController::class, 'getReceivablesHistory'])->name('receivables.history');
        Route::post('/receivables/pay-accumulative', [\App\Http\Controllers\TransactionController::class, 'storeAccumulativeInstallment'])->name('receivables.pay-accumulative');
        Route::post('/transactions/{transaction}/installments', [\App\Http\Controllers\TransactionController::class, 'storeInstallment'])->name('transactions.store-installment');

        // ── Pembelian & Stok Masuk (Procurement & Utang Supplier) ──
        Route::get('/purchases', [\App\Http\Controllers\Admin\PurchaseController::class, 'index'])->name('purchases.index');
        Route::post('/purchases', [\App\Http\Controllers\Admin\PurchaseController::class, 'store'])->name('purchases.store');
        Route::post('/purchases/manual-debt', [\App\Http\Controllers\Admin\PurchaseController::class, 'storeManualDebt'])->name('purchases.store-manual-debt');
        Route::post('/purchases/quick-create-product', [\App\Http\Controllers\Admin\PurchaseController::class, 'quickCreateProduct'])->name('purchases.quick-create-product');
        Route::get('/purchases/{purchase}', [\App\Http\Controllers\Admin\PurchaseController::class, 'show'])->name('purchases.show');
        Route::put('/purchases/{purchase}', [\App\Http\Controllers\Admin\PurchaseController::class, 'update'])->name('purchases.update');
        Route::delete('/purchases/{purchase}', [\App\Http\Controllers\Admin\PurchaseController::class, 'destroy'])->name('purchases.destroy');
        Route::post('/purchases/{purchase}/pay-debt', [\App\Http\Controllers\Admin\PurchaseController::class, 'payDebt'])->name('purchases.pay-debt');

        // Product CRUD
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::post('/products/owner-whatsapp', [\App\Http\Controllers\ProductController::class, 'saveOwnerWhatsapp'])->name('products.owner-whatsapp');
        Route::post('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::post('/products/{product}/toggle-active', [\App\Http\Controllers\ProductController::class, 'toggleActive'])->name('products.toggle-active');
        Route::post('/products/{product}/quick-set-price', [\App\Http\Controllers\ProductController::class, 'quickSetPrice'])->name('products.quick-set-price');
        Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');

        // Fast Photo Upload
        Route::get('/products/fast-upload', [\App\Http\Controllers\ProductController::class, 'fastUploadPage'])->name('products.fast-upload');
        Route::post('/products/{product}/upload-photo', [\App\Http\Controllers\ProductController::class, 'uploadPhoto'])->name('products.upload-photo');

        // Category CRUD
        Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Cashier CRUD
        Route::post('/cashiers', [\App\Http\Controllers\CashierController::class, 'store'])->name('cashiers.store');
        Route::put('/cashiers/{user}', [\App\Http\Controllers\CashierController::class, 'update'])->name('cashiers.update');
        Route::delete('/cashiers/{user}', [\App\Http\Controllers\CashierController::class, 'destroy'])->name('cashiers.destroy');
        Route::post('/impersonate/{user}', [\App\Http\Controllers\CashierController::class, 'impersonate'])->name('impersonate');

        // Transaction Management (Admin can view all, edit, delete, cancel)
        Route::get('/transactions/export', [\App\Http\Controllers\TransactionController::class, 'export'])->name('transactions.export');
        Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'adminIndex'])->name('transactions.index');
        Route::put('/transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'update'])->name('transactions.update');
        Route::post('/transactions/{transaction}/cancel', [\App\Http\Controllers\TransactionController::class, 'cancel'])->name('transactions.cancel');
        Route::delete('/transactions/{transaction}', [\App\Http\Controllers\TransactionController::class, 'destroy'])->name('transactions.destroy');

        // ── Admin: Manajemen Transfer Stok ──────────────────────
        Route::get('/stock-transfers', [\App\Http\Controllers\StockTransferController::class, 'index'])->name('stock-transfers.index');
        Route::get('/stock-transfers/create', [\App\Http\Controllers\StockTransferController::class, 'create'])->name('stock-transfers.create');
        Route::post('/stock-transfers', [\App\Http\Controllers\StockTransferController::class, 'store'])->name('stock-transfers.store');
        Route::get('/stock-transfers/{stockTransfer}', [\App\Http\Controllers\StockTransferController::class, 'show'])->name('stock-transfers.show');
        Route::post('/stock-transfers/{stockTransfer}/approve', [\App\Http\Controllers\StockTransferController::class, 'approve'])->name('stock-transfers.approve');
        Route::post('/stock-transfers/{stockTransfer}/approve-adjusted', [\App\Http\Controllers\StockTransferController::class, 'approveWithAdjustment'])->name('stock-transfers.approve-adjusted');
        Route::post('/stock-transfers/{stockTransfer}/reject',  [\App\Http\Controllers\StockTransferController::class, 'reject'])->name('stock-transfers.reject');
        Route::post('/stock-transfers/{stockTransfer}/cancel',  [\App\Http\Controllers\StockTransferController::class, 'cancel'])->name('stock-transfers.cancel');

        // AJAX: Stok per lokasi & koreksi stok manual
        Route::get('/stock-by-location', [\App\Http\Controllers\StockTransferController::class, 'getStockByLocation'])->name('stock-by-location');
        Route::post('/stock-adjust', [\App\Http\Controllers\StockTransferController::class, 'adjustStock'])->name('stock-adjust');

        // Repack / Pecah Stok Routes
        Route::get('/products/{product}/conversions', [\App\Http\Controllers\RepackController::class, 'getConversions'])->name('products.conversions');
        Route::resource('repack', \App\Http\Controllers\RepackController::class)->only(['index', 'create', 'store']);
        Route::resource('conversions', \App\Http\Controllers\ProductConversionController::class)->only(['index', 'store', 'destroy']);

        // Shop Settings Management
        Route::post('/settings', [\App\Http\Controllers\ShopSettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/toggle-shop', [\App\Http\Controllers\ShopSettingController::class, 'toggleShop'])->name('settings.toggle_shop');
        Route::post('/settings/sync-profile', [\App\Http\Controllers\ShopSettingController::class, 'syncFromApi'])->name('settings.sync_profile');

        // ── Online Orders Management (Pesanan dari toko online) ──────
        Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [\App\Http\Controllers\OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}/edit', [\App\Http\Controllers\OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/items-price', [\App\Http\Controllers\OrderController::class, 'updateItemPrices'])->name('orders.update-items-price');
        Route::post('/orders/{order}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::get('/orders/{order}/check-payment', [\App\Http\Controllers\OrderController::class, 'checkPayment'])->name('orders.check-payment');
        Route::get('/orders/{order}/print', [\App\Http\Controllers\OrderController::class, 'printReceipt'])->name('orders.print');
        Route::get('/orders/{order}/receipt-pdf', [\App\Http\Controllers\OrderController::class, 'receiptPdf'])->name('orders.receipt-pdf');
        Route::delete('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'destroy'])->name('orders.destroy');

        // ── Banner Promo ──────────────────────────────────────────
        Route::get('/banners', [\App\Http\Controllers\BannerController::class, 'index'])->name('banners.index');
        Route::post('/banners', [\App\Http\Controllers\BannerController::class, 'store'])->name('banners.store');
        Route::post('/banners/bulk-status', [\App\Http\Controllers\BannerController::class, 'bulkStatus'])->name('banners.bulk-status');
        Route::patch('/banners/{banner}/toggle', [\App\Http\Controllers\BannerController::class, 'toggle'])->name('banners.toggle');
        Route::put('/banners/{banner}', [\App\Http\Controllers\BannerController::class, 'update'])->name('banners.update');
        Route::delete('/banners/{banner}', [\App\Http\Controllers\BannerController::class, 'destroy'])->name('banners.destroy');

        // ── Kupon / Kode Promo ────────────────────────────────────
        Route::get('/coupons', [\App\Http\Controllers\CouponAdminController::class, 'index'])->name('coupons.index');
        Route::post('/coupons', [\App\Http\Controllers\CouponAdminController::class, 'store'])->name('coupons.store');
        Route::put('/coupons/{coupon}', [\App\Http\Controllers\CouponAdminController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{coupon}', [\App\Http\Controllers\CouponAdminController::class, 'destroy'])->name('coupons.destroy');

        // ── Promo Terintegrasi (POS & /shop) ──────────────────────
        Route::get('/promos', [\App\Http\Controllers\PromoController::class, 'index'])->name('promos.index');
        Route::post('/promos', [\App\Http\Controllers\PromoController::class, 'store'])->name('promos.store');
        Route::put('/promos/{promo}', [\App\Http\Controllers\PromoController::class, 'update'])->name('promos.update');
        Route::post('/promos/{promo}/toggle', [\App\Http\Controllers\PromoController::class, 'toggle'])->name('promos.toggle');
        Route::delete('/promos/{promo}', [\App\Http\Controllers\PromoController::class, 'destroy'])->name('promos.destroy');

        // ── Kode Referral ─────────────────────────────────────────
        Route::get('/referrals', [\App\Http\Controllers\ReferralCodeController::class, 'index'])->name('referrals.index');
        Route::post('/referrals', [\App\Http\Controllers\ReferralCodeController::class, 'store'])->name('referrals.store');
        Route::put('/referrals/{referralCode}', [\App\Http\Controllers\ReferralCodeController::class, 'update'])->name('referrals.update');
        Route::delete('/referrals/{referralCode}', [\App\Http\Controllers\ReferralCodeController::class, 'destroy'])->name('referrals.destroy');

        // ── Ulasan Produk (Moderasi) ──────────────────────────────
        Route::get('/reviews', [\App\Http\Controllers\ProductReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/approve', [\App\Http\Controllers\ProductReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [\App\Http\Controllers\ProductReviewController::class, 'destroy'])->name('reviews.destroy');

        // ── Manajemen Afiliasi B2B (Tour Leader) ──────────────────
        Route::get('/affiliates', [\App\Http\Controllers\Admin\AffiliateController::class, 'index'])->name('affiliates.index');
        Route::post('/affiliates', [\App\Http\Controllers\Admin\AffiliateController::class, 'store'])->name('affiliates.store');
        Route::put('/affiliates/{affiliate}', [\App\Http\Controllers\Admin\AffiliateController::class, 'update'])->name('affiliates.update');
        Route::patch('/affiliates/{affiliate}/quick-rate', [\App\Http\Controllers\Admin\AffiliateController::class, 'quickUpdateRate'])->name('affiliates.quick-rate');
        Route::post('/affiliates/{affiliate}/payout', [\App\Http\Controllers\Admin\AffiliateController::class, 'payout'])->name('affiliates.payout');
        Route::get('/affiliates/{affiliate}/ledger', [\App\Http\Controllers\Admin\AffiliateController::class, 'ledger'])->name('affiliates.ledger');
        Route::delete('/affiliates/{affiliate}', [\App\Http\Controllers\Admin\AffiliateController::class, 'destroy'])->name('affiliates.destroy');

        // ── Manajemen Member & Program Loyalty ───────────────────
        Route::get('/members', [\App\Http\Controllers\MemberController::class, 'index'])->name('members.index');
        Route::post('/members', [\App\Http\Controllers\MemberController::class, 'store'])->name('members.store');
        Route::post('/members/merge', [\App\Http\Controllers\MemberController::class, 'merge'])->name('members.merge');
        Route::get('/members/{member}', [\App\Http\Controllers\MemberController::class, 'show'])->name('members.show');
        Route::put('/members/{member}', [\App\Http\Controllers\MemberController::class, 'update'])->name('members.update');
        Route::post('/members/{member}/adjust-points', [\App\Http\Controllers\MemberController::class, 'adjustPoints'])->name('members.adjust-points');

        Route::get('/loyalty-settings', [\App\Http\Controllers\LoyaltySettingController::class, 'edit'])->name('loyalty-settings.edit');
        Route::put('/loyalty-settings', [\App\Http\Controllers\LoyaltySettingController::class, 'update'])->name('loyalty-settings.update');
    });


    // Owner routes (Accessible by owner and admin)
    Route::middleware('role:owner,admin')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'owner'])->name('dashboard');
        Route::get('/performance-analysis', [\App\Http\Controllers\DashboardController::class, 'getPerformanceAnalysis'])->name('performance.analysis');
        Route::get('/performance-analysis/export-pdf', [\App\Http\Controllers\DashboardController::class, 'exportAiAnalysisPdf'])->name('performance.analysis.export-pdf');
        Route::post('/performance-chat', [\App\Http\Controllers\DashboardController::class, 'performanceChat'])->name('performance.chat');

        Route::get('/dashboard/export', [\App\Http\Controllers\DashboardController::class, 'exportOwnerReport'])->name('dashboard.export');
        Route::get('/dashboard/export-best-sellers', [\App\Http\Controllers\DashboardController::class, 'exportBestSellers'])->name('dashboard.export-best-sellers');
        Route::get('/dashboard/best-seller-detail', [\App\Http\Controllers\DashboardController::class, 'getBestSellerDetail'])->name('dashboard.best-seller-detail');
        Route::get('/dashboard/best-sellers-all', [\App\Http\Controllers\DashboardController::class, 'getBestSellersAll'])->name('dashboard.best-sellers-all');

        // Transaction History (Owner read-only)
        Route::get('/transactions/export', [\App\Http\Controllers\TransactionController::class, 'export'])->name('transactions.export');
        Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'ownerIndex'])->name('transactions.index');

        // ── Owner: Laporan Stok Multi-Cabang ────────────────────
        Route::get('/stock-report', [\App\Http\Controllers\StockReportController::class, 'index'])->name('stock-report');
        Route::get('/stock-report/export', [\App\Http\Controllers\StockReportController::class, 'export'])->name('stock-report.export');
        Route::get('/stock-adjustment-log', [\App\Http\Controllers\StockReportController::class, 'adjustmentLog'])->name('stock-adjustment-log');
        Route::get('/product-logs', [\App\Http\Controllers\ProductActivityLogController::class, 'index'])->name('product-logs');
        Route::get('/product-logs/export', [\App\Http\Controllers\ProductActivityLogController::class, 'export'])->name('product-logs.export');
        Route::post('/product-logs/backfill', [\App\Http\Controllers\ProductActivityLogController::class, 'backfill'])->name('product-logs.backfill');
        Route::get('/dead-stock', [\App\Http\Controllers\StockReportController::class, 'deadStock'])->name('dead-stock');
        Route::get('/dead-stock/export', [\App\Http\Controllers\StockReportController::class, 'exportDeadStock'])->name('dead-stock.export');

        // Owner juga bisa approve/reject transfer
        Route::post('/stock-transfers/{stockTransfer}/approve', [\App\Http\Controllers\StockTransferController::class, 'approve'])->name('stock-transfers.approve');
        Route::post('/stock-transfers/{stockTransfer}/approve-adjusted', [\App\Http\Controllers\StockTransferController::class, 'approveWithAdjustment'])->name('stock-transfers.approve-adjusted');
        Route::post('/stock-transfers/{stockTransfer}/reject',  [\App\Http\Controllers\StockTransferController::class, 'reject'])->name('stock-transfers.reject');
        Route::get('/stock-transfers', [\App\Http\Controllers\StockTransferController::class, 'index'])->name('stock-transfers.index');
        Route::get('/stock-transfers/{stockTransfer}', [\App\Http\Controllers\StockTransferController::class, 'show'])->name('stock-transfers.show');

        // ── Owner/Admin: Kesehatan & Self-Repair Sistem ─────────
        Route::get('/system-repair', [\App\Http\Controllers\SystemRepairController::class, 'index'])->name('system-repair');
        Route::post('/system-repair/diagnose', [\App\Http\Controllers\SystemRepairController::class, 'diagnose'])->name('system-repair.diagnose');
        Route::post('/system-repair/run', [\App\Http\Controllers\SystemRepairController::class, 'run'])->name('system-repair.run');
        Route::post('/system-repair/clear-logs', [\App\Http\Controllers\SystemRepairController::class, 'clearLogs'])->name('system-repair.clear-logs');
        Route::post('/system-repair/rescue-key', [\App\Http\Controllers\SystemRepairController::class, 'generateRescueKey'])->name('system-repair.rescue-key');

        // ── Owner/Admin: Biaya Tetap, Sewa & Gaji Karyawan ──────
        Route::get('/fixed-expenses', [\App\Http\Controllers\FixedExpenseController::class, 'index'])->name('fixed-expenses.index');
        Route::post('/fixed-expenses', [\App\Http\Controllers\FixedExpenseController::class, 'store'])->name('fixed-expenses.store');
        Route::put('/fixed-expenses/{fixedExpense}', [\App\Http\Controllers\FixedExpenseController::class, 'update'])->name('fixed-expenses.update');
        Route::post('/fixed-expenses/{fixedExpense}/toggle', [\App\Http\Controllers\FixedExpenseController::class, 'toggle'])->name('fixed-expenses.toggle');
        Route::delete('/fixed-expenses/{fixedExpense}', [\App\Http\Controllers\FixedExpenseController::class, 'destroy'])->name('fixed-expenses.destroy');
        Route::post('/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');
    });

    // ── Simulasi & Generator Paket Sesuai Budget (Admin, Kasir, Owner) ──
    Route::middleware('role:admin,kasir,owner')->prefix('budget-planner')->name('budget-planner.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BudgetPlannerController::class, 'index'])->name('index');
        Route::post('/generate', [\App\Http\Controllers\BudgetPlannerController::class, 'generate'])->name('generate');
        Route::post('/export-pdf', [\App\Http\Controllers\BudgetPlannerController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/templates', [\App\Http\Controllers\BudgetPlannerController::class, 'listTemplates'])->name('templates.index');
        Route::post('/templates', [\App\Http\Controllers\BudgetPlannerController::class, 'storeTemplate'])->name('templates.store');
        Route::put('/templates/{template}', [\App\Http\Controllers\BudgetPlannerController::class, 'updateTemplate'])->name('templates.update');
        Route::delete('/templates/{template}', [\App\Http\Controllers\BudgetPlannerController::class, 'destroyTemplate'])->name('templates.destroy');
    });

    // ── Generator Daftar Harga / Pricelist (Admin, Kasir, Owner) ──
    Route::middleware('role:admin,kasir,owner')->prefix('pricelist')->name('pricelist.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PricelistController::class, 'adminIndex'])->name('index');
        Route::post('/pdf', [\App\Http\Controllers\PricelistController::class, 'adminPdf'])->name('pdf');
    });

    Route::post('/leave-impersonate', [\App\Http\Controllers\CashierController::class, 'leaveImpersonate'])->name('admin.impersonate.leave');
});

// ── Portal Mobile-First Tour Leader B2B (Dapat diakses langsung via link/kode) ──
Route::get('/tour-leader/{code?}', [\App\Http\Controllers\TourLeader\PortalController::class, 'dashboard'])->name('tour_leader.dashboard');
Route::post('/tour-leader/{affiliate}/withdraw', [\App\Http\Controllers\TourLeader\PortalController::class, 'withdraw'])->name('tour_leader.withdraw');

require __DIR__.'/auth.php';

// Fallback untuk memuat gambar produk dari storage
// Security: cek file lokal terlebih dahulu & cegah redirect loop tak terbatas di production
Route::get('/struk/{transaction}', [\App\Http\Controllers\TransactionController::class, 'digitalReceipt'])
    ->middleware('signed')
    ->name('receipt.digital');

// Banner promo shop: sajikan langsung dari storage/app/public/banners
// Stateless (0 query DB / 0 session) + mendukung HTTP 304 Not Modified agar hemat CPU & bandwidth
Route::get('storage/banners/{filename}', function (\Illuminate\Http\Request $request, $filename) {
    if (!preg_match('/\.(jpg|jpeg|png|webp|gif|avif)$/i', $filename)) {
        abort(404);
    }

    $localPath = storage_path('app/public/banners/' . basename($filename));
    if (!is_file($localPath)) {
        abort(404);
    }

    $mtime = (int) @filemtime($localPath);
    $size = (int) @filesize($localPath);
    $etag = '"' . dechex($mtime) . '-' . dechex($size) . '"';
    $lastModified = gmdate('D, d M Y H:i:s', $mtime) . ' GMT';

    $ifNoneMatch = trim((string) $request->header('If-None-Match'));
    $ifModifiedSince = trim((string) $request->header('If-Modified-Since'));
    if ($ifNoneMatch === $etag || ($ifNoneMatch === '' && $ifModifiedSince !== '' && @strtotime($ifModifiedSince) >= $mtime)) {
        return response('', 304, [
            'ETag' => $etag,
            'Last-Modified' => $lastModified,
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }

    $mimeMap = [
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'webp' => 'image/webp', 'gif' => 'image/gif', 'avif' => 'image/avif',
    ];
    $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));

    return response()->stream(function () use ($localPath) {
        $handle = @fopen($localPath, 'rb');
        if ($handle === false) {
            return;
        }
        fpassthru($handle);
        fclose($handle);
    }, 200, [
        'Content-Type' => $mimeMap[$ext] ?? 'application/octet-stream',
        'Content-Length' => (string) $size,
        'ETag' => $etag,
        'Last-Modified' => $lastModified,
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->withoutMiddleware('web')->name('storage.banners');

Route::get('storage/products/{filename}', function (\Illuminate\Http\Request $request, $filename) {
    if (!preg_match('/\.(jpg|jpeg|png|webp|gif|avif)$/i', $filename)) {
        abort(404);
    }

    $cleanName = basename($filename);
    $localPath = storage_path('app/public/products/' . $cleanName);

    // 1. Jika file fisik ada di storage lokal/server ini, kirim stateless (0 session DB) + dukung HTTP 304
    if (is_file($localPath)) {
        $mtime = (int) @filemtime($localPath);
        $size = (int) @filesize($localPath);
        $etag = '"' . dechex($mtime) . '-' . dechex($size) . '"';
        $lastModified = gmdate('D, d M Y H:i:s', $mtime) . ' GMT';

        $ifNoneMatch = trim((string) $request->header('If-None-Match'));
        $ifModifiedSince = trim((string) $request->header('If-Modified-Since'));
        if ($ifNoneMatch === $etag || ($ifNoneMatch === '' && $ifModifiedSince !== '' && @strtotime($ifModifiedSince) >= $mtime)) {
            return response('', 304, [
                'ETag' => $etag,
                'Last-Modified' => $lastModified,
                'Cache-Control' => 'public, max-age=2592000',
            ]);
        }

        $mimeMap = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
            'webp' => 'image/webp', 'gif' => 'image/gif', 'avif' => 'image/avif',
        ];
        $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));

        return response()->stream(function () use ($localPath) {
            $handle = @fopen($localPath, 'rb');
            if ($handle === false) {
                return;
            }
            fpassthru($handle);
            fclose($handle);
        }, 200, [
            'Content-Type' => $mimeMap[$ext] ?? 'application/octet-stream',
            'Content-Length' => (string) $size,
            'ETag' => $etag,
            'Last-Modified' => $lastModified,
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }

    // 2. Jika di production / host live, JANGAN redirect ke diri sendiri karena memicu loop tak berujung (CPU 100%)
    $currentHost = $request->getHost();
    if (app()->environment('production') || str_contains($currentHost, 'pusatkurmacianjur')) {
        abort(404);
    }

    // 3. Fallback hanya untuk development lokal (localhost)
    return redirect('https://pos.pusatkurmacianjur.my.id/storage/products/' . rawurlencode($cleanName));
})->withoutMiddleware('web');
