<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Services\InvoicePdfService;

use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PickupLocationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\InventoryLogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Public Store
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'km'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->where('locale', 'en|km')->name('lang.switch');

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->hasAnyRole(['admin', 'employee', 'administrator', 'manager', 'staff'])) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->name('dashboard');

Route::get('/', [StoreController::class, 'home'])->name('home');

Route::get('/products', [StoreController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [StoreController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Coupons (apply/remove)
|--------------------------------------------------------------------------
*/
Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');

/*
|--------------------------------------------------------------------------
| Blog (public)
|--------------------------------------------------------------------------
*/
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

/*
|--------------------------------------------------------------------------
| Authenticated Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Account pages (optional)
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::delete('/account/profile/avatar', [AccountController::class, 'removeAvatar'])->name('account.profile.avatar.remove');

    Route::get('/account/password', [AccountController::class, 'password'])->name('account.password');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    Route::get('/account/address', [AccountController::class, 'address'])->name('account.address');
    Route::post('/account/address', [AccountController::class, 'updateAddress'])->name('account.address.update');

    // Reviews
    Route::post('/products/{product:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'form'])->name('checkout.form');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');

    // My Orders
    Route::get('/my-orders', [OrderController::class, 'mine'])->name('orders.mine');
    Route::get('/my-orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/my-orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/my-orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('/my-orders/{order}/invoice-pdf', function (Order $order, InvoicePdfService $svc) {
        abort_if($order->user_id !== auth()->id(), 403);
        return $svc->make($order)->download("invoice-{$order->id}.pdf");
    })->name('orders.invoice.pdf');

    Route::get('/thank-you/{order}', function (Order $order) {
        abort_if($order->user_id !== auth()->id(), 403);
        return view('store.thank_you', compact('order'));
    })->name('orders.thankyou');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/wishlist/remove/{wishlistItem}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

/*
|--------------------------------------------------------------------------
| Admin + Employee Routes (role gate) + permission restriction
|--------------------------------------------------------------------------
| ✅ IMPORTANT:
| - Only ONE admin group
| - No Banner/Audit routes inside role:admin-only
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,employee'])
    ->group(function () {

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        /*
        | Notification bell (no extra permission — any admin/employee sees their own)
        */
        Route::get('notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::post('notifications/{id}/read', [NotificationController::class, 'markRead'])
            ->name('notifications.read');

        Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])
            ->name('notifications.read-all');

        /*
        | Orders (employee allowed if permission)
        */
        Route::get('orders', [AdminOrderController::class, 'index'])
            ->middleware('permission:orders.view')
            ->name('orders.index');

        Route::get('orders-export', [AdminOrderController::class, 'exportCsv'])
            ->middleware('permission:orders.view')
            ->name('orders.export');

        Route::get('orders/{order}', [AdminOrderController::class, 'show'])
            ->middleware('permission:orders.view')
            ->name('orders.show');

        Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->middleware('permission:orders.edit')
            ->name('orders.status');

        Route::post('orders/{order}/paid', [AdminOrderController::class, 'markPaid'])
            ->middleware('permission:orders.edit')
            ->name('orders.paid');

        Route::post('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])
            ->middleware('permission:orders.edit')
            ->name('orders.cancel');

        /*
        | Inventory Logs
        */
        Route::get('inventory-logs', [InventoryLogController::class, 'index'])
            ->middleware('permission:products.view')
            ->name('inventory.logs');

        /*
        | Products (permission based)
        */
        Route::get('products', [AdminProductController::class, 'index'])
            ->middleware('permission:products.view')
            ->name('products.index');

        Route::get('products/create', [AdminProductController::class, 'create'])
            ->middleware('permission:products.edit')
            ->name('products.create');

        Route::post('products', [AdminProductController::class, 'store'])
            ->middleware('permission:products.edit')
            ->name('products.store');

        Route::get('products/{product}/edit', [AdminProductController::class, 'edit'])
            ->middleware('permission:products.edit')
            ->name('products.edit');

        Route::put('products/{product}', [AdminProductController::class, 'update'])
            ->middleware('permission:products.edit')
            ->name('products.update');

        Route::delete('products/{product}', [AdminProductController::class, 'destroy'])
            ->middleware('permission:products.edit')
            ->name('products.destroy');

        // ✅ Variants use ProductController methods (NO missing ProductVariantController)
        Route::post('products/{product}/variants', [AdminProductController::class, 'storeVariant'])
            ->middleware('permission:products.edit')
            ->name('products.variants.store');

        Route::put('products/{product}/variants/{variant}', [AdminProductController::class, 'updateVariant'])
            ->middleware('permission:products.edit')
            ->name('products.variants.update');

        Route::delete('products/{product}/variants/{variant}', [AdminProductController::class, 'destroyVariant'])
            ->middleware('permission:products.edit')
            ->name('products.variants.destroy');

        // Gallery images
        Route::post('products/{product}/images', [AdminProductController::class, 'storeImages'])
            ->middleware('permission:products.edit')
            ->name('products.images.store');

        Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])
            ->middleware('permission:products.edit')
            ->name('products.images.destroy');

        Route::post('products/{product}/images/{image}/cover', [AdminProductController::class, 'makeCoverImage'])
            ->middleware('permission:products.edit')
            ->name('products.images.cover');

        /*
        | Categories (permission based)
        */
        Route::get('categories', [AdminCategoryController::class, 'index'])
            ->middleware('permission:categories.view')
            ->name('categories.index');

        Route::get('categories/create', [AdminCategoryController::class, 'create'])
            ->middleware('permission:categories.edit')
            ->name('categories.create');

        Route::post('categories', [AdminCategoryController::class, 'store'])
            ->middleware('permission:categories.edit')
            ->name('categories.store');

        Route::get('categories/{category}/edit', [AdminCategoryController::class, 'edit'])
            ->middleware('permission:categories.edit')
            ->name('categories.edit');

        Route::put('categories/{category}', [AdminCategoryController::class, 'update'])
            ->middleware('permission:categories.edit')
            ->name('categories.update');

        Route::delete('categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->middleware('permission:categories.edit')
            ->name('categories.destroy');

        Route::get('brands', [BrandController::class, 'index'])
            ->middleware('permission:brands.view')
            ->name('brands.index');

        Route::get('brands/create', [BrandController::class, 'create'])
            ->middleware('permission:brands.edit')
            ->name('brands.create');

        Route::post('brands', [BrandController::class, 'store'])
            ->middleware('permission:brands.edit')
            ->name('brands.store');

        Route::get('brands/{brand}/edit', [BrandController::class, 'edit'])
            ->middleware('permission:brands.edit')
            ->name('brands.edit');

        Route::put('brands/{brand}', [BrandController::class, 'update'])
            ->middleware('permission:brands.edit')
            ->name('brands.update');

        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])
            ->middleware('permission:brands.edit')
            ->name('brands.destroy');

                /*
        |--------------------------------------------------------------------------
        | Stock Management / Operations
        |--------------------------------------------------------------------------
        */

        // Suppliers — simple master-data CRUD, no detail view
        Route::resource('suppliers', SupplierController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:suppliers.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:suppliers.edit')
            ->names('suppliers');

        // Staff — simple master-data CRUD, no detail view
        Route::resource('staff', StaffController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:staff.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:staff.edit')
            ->names('staff');

        // Customers — simple master-data CRUD, no detail view. Holds customer
        // PII (name/phone/address), so gated like the other sensitive areas.
        Route::resource('customers', CustomerController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:customers.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:customers.edit')
            ->names('customers');

        // Warehouses — simple master-data CRUD, no detail view
        Route::resource('warehouses', WarehouseController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:warehouses.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:warehouses.edit')
            ->names('warehouses');

        // Purchases — immutable ledger entries (delete + recreate to correct), no edit
        Route::resource('purchases', PurchaseController::class)
            ->except(['edit', 'update'])
            ->middlewareFor(['index', 'show'], 'permission:purchases.view')
            ->middlewareFor(['create', 'store'], 'permission:purchases.create')
            ->middlewareFor('destroy', 'permission:purchases.delete')
            ->names('purchases');

        // Sales — immutable ledger entries (delete + recreate to correct), no edit
        Route::resource('sales', SaleController::class)
            ->except(['edit', 'update'])
            ->middlewareFor(['index', 'show'], 'permission:sales.view')
            ->middlewareFor(['create', 'store'], 'permission:sales.create')
            ->middlewareFor('destroy', 'permission:sales.delete')
            ->names('sales');

        // Returns — immutable ledger entries (delete + recreate to correct), no edit
        Route::resource('returns', ReturnController::class)
            ->except(['edit', 'update'])
            ->middlewareFor(['index', 'show'], 'permission:returns.view')
            ->middlewareFor(['create', 'store'], 'permission:returns.create')
            ->middlewareFor('destroy', 'permission:returns.delete')
            ->names('returns');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        // Financial/stock reports — single permission covers browsing and
        // exporting all of them, since they expose the same sensitive data.
        Route::middleware('permission:reports.view')->group(function () {
            Route::get('reports/stock', [ReportController::class, 'stock'])
                ->name('reports.stock');

            Route::get('reports/purchases', [ReportController::class, 'purchases'])
                ->name('reports.purchases');

            Route::get('reports/orders', [ReportController::class, 'orders'])
                ->name('reports.orders');

            Route::get('reports/top-products', [ReportController::class, 'topProducts'])
                ->name('reports.top-products');

            Route::get('reports/monthly', [ReportController::class, 'monthly'])
                ->name('reports.monthly');

            Route::get('reports/sales', [ReportController::class, 'sales'])
                ->name('reports.sales');

            Route::get('reports/returns', [ReportController::class, 'returns'])
                ->name('reports.returns');

            Route::get('reports/stock/export-csv', [ReportController::class, 'exportStockCsv'])
                ->name('reports.stock.export-csv');
            Route::get('reports/stock/export-pdf', [ReportController::class, 'exportStockPdf'])
                ->name('reports.stock.export-pdf');

            Route::get('reports/purchases/export-csv', [ReportController::class, 'exportPurchasesCsv'])
                ->name('reports.purchases.export-csv');
            Route::get('reports/purchases/export-pdf', [ReportController::class, 'exportPurchasesPdf'])
                ->name('reports.purchases.export-pdf');

            Route::get('reports/orders/export-csv', [ReportController::class, 'exportOrdersCsv'])
                ->name('reports.orders.export-csv');
            Route::get('reports/orders/export-pdf', [ReportController::class, 'exportOrdersPdf'])
                ->name('reports.orders.export-pdf');

            Route::get('reports/top-products/export-csv', [ReportController::class, 'exportTopProductsCsv'])
                ->name('reports.top-products.export-csv');
            Route::get('reports/top-products/export-pdf', [ReportController::class, 'exportTopProductsPdf'])
                ->name('reports.top-products.export-pdf');

            Route::get('reports/monthly/export-pdf', [ReportController::class, 'exportMonthlyPdf'])
                ->name('reports.monthly.export-pdf');

            Route::get('reports/sales/export-csv', [ReportController::class, 'exportSalesCsv'])
                ->name('reports.sales.export-csv');
            Route::get('reports/sales/export-pdf', [ReportController::class, 'exportSalesPdf'])
                ->name('reports.sales.export-pdf');

            Route::get('reports/returns/export-csv', [ReportController::class, 'exportReturnsCsv'])
                ->name('reports.returns.export-csv');
            Route::get('reports/returns/export-pdf', [ReportController::class, 'exportReturnsPdf'])
                ->name('reports.returns.export-pdf');
        });

        // No detail view for any of these — edit covers it. Gated per-action
        // like the rest of the admin area: .view for browsing, .edit for
        // anything that changes payment/shipping/pickup configuration.
        Route::resource('delivery-methods', DeliveryMethodController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:delivery-methods.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:delivery-methods.edit')
            ->names('delivery-methods');

        Route::resource('pickup-locations', PickupLocationController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:pickup-locations.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:pickup-locations.edit')
            ->names('pickup-locations');

        Route::resource('payment-methods', PaymentMethodController::class)
            ->except(['show'])
            ->middlewareFor('index', 'permission:payment-methods.view')
            ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:payment-methods.edit')
            ->names('payment-methods');

        Route::get('settings', [SettingController::class, 'index'])
            ->middleware('permission:settings.view')
            ->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])
            ->middleware('permission:settings.edit')
            ->name('settings.update');

        /*
        | Reviews
        */
        Route::get('reviews', [AdminReviewController::class, 'index'])
            ->middleware('permission:reviews.view')
            ->name('reviews.index');

        Route::post('reviews/{review}/approve', [AdminReviewController::class, 'approve'])
            ->middleware('permission:reviews.edit')
            ->name('reviews.approve');

        Route::post('reviews/{review}/hide', [AdminReviewController::class, 'hide'])
            ->middleware('permission:reviews.edit')
            ->name('reviews.hide');

        Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])
            ->middleware('permission:reviews.edit')
            ->name('reviews.destroy');

        /*
        | Coupons
        */
        Route::get('coupons', [AdminCouponController::class, 'index'])
            ->middleware('permission:coupons.view')
            ->name('coupons.index');

        Route::get('coupons/create', [AdminCouponController::class, 'create'])
            ->middleware('permission:coupons.edit')
            ->name('coupons.create');

        Route::post('coupons', [AdminCouponController::class, 'store'])
            ->middleware('permission:coupons.edit')
            ->name('coupons.store');

        Route::get('coupons/{coupon}/edit', [AdminCouponController::class, 'edit'])
            ->middleware('permission:coupons.edit')
            ->name('coupons.edit');

        Route::put('coupons/{coupon}', [AdminCouponController::class, 'update'])
            ->middleware('permission:coupons.edit')
            ->name('coupons.update');

        Route::delete('coupons/{coupon}', [AdminCouponController::class, 'destroy'])
            ->middleware('permission:coupons.edit')
            ->name('coupons.destroy');

        /*
        | ✅ BANNERS (NOT admin-only)
        */
        Route::get('banners', [BannerController::class, 'index'])
            ->middleware('permission:banners.view')
            ->name('banners.index');

        Route::get('banners/create', [BannerController::class, 'create'])
            ->middleware('permission:banners.edit')
            ->name('banners.create');

        Route::post('banners', [BannerController::class, 'store'])
            ->middleware('permission:banners.edit')
            ->name('banners.store');

        Route::get('banners/{banner}/edit', [BannerController::class, 'edit'])
            ->middleware('permission:banners.edit')
            ->name('banners.edit');

        Route::put('banners/{banner}', [BannerController::class, 'update'])
            ->middleware('permission:banners.edit')
            ->name('banners.update');

        Route::delete('banners/{banner}', [BannerController::class, 'destroy'])
            ->middleware('permission:banners.edit')
            ->name('banners.destroy');

        /*
        | ✅ AUDIT LOGS (NOT admin-only)
        */
        Route::get('audit-logs', [AuditLogController::class, 'index'])
            ->middleware('permission:audit.view')
            ->name('audit.index');

        /*
        | Blog Admin
        */
        Route::prefix('blog')->name('blog.')->group(function () {

            Route::get('posts', [BlogPostController::class, 'index'])
                ->middleware('permission:blog.view')->name('posts.index');

            Route::get('posts/create', [BlogPostController::class, 'create'])
                ->middleware('permission:blog.create')->name('posts.create');

            Route::post('posts', [BlogPostController::class, 'store'])
                ->middleware('permission:blog.create')->name('posts.store');

            Route::get('posts/{post}/edit', [BlogPostController::class, 'edit'])
                ->middleware('permission:blog.edit')->name('posts.edit');

            Route::put('posts/{post}', [BlogPostController::class, 'update'])
                ->middleware('permission:blog.edit')->name('posts.update');

            Route::delete('posts/{post}', [BlogPostController::class, 'destroy'])
                ->middleware('permission:blog.delete')->name('posts.destroy');

            // Categories
            Route::get('categories', [BlogCategoryController::class, 'index'])
                ->middleware('permission:blog.view')->name('categories.index');

            Route::get('categories/create', [BlogCategoryController::class, 'create'])
                ->middleware('permission:blog.create')->name('categories.create');

            Route::post('categories', [BlogCategoryController::class, 'store'])
                ->middleware('permission:blog.create')->name('categories.store');

            Route::get('categories/{category}/edit', [BlogCategoryController::class, 'edit'])
                ->middleware('permission:blog.edit')->name('categories.edit');

            Route::put('categories/{category}', [BlogCategoryController::class, 'update'])
                ->middleware('permission:blog.edit')->name('categories.update');

            Route::delete('categories/{category}', [BlogCategoryController::class, 'destroy'])
                ->middleware('permission:blog.delete')->name('categories.destroy');
        });

        /*
        | Users + Roles (ADMIN ONLY)
        */
        Route::middleware('role:admin')->group(function () {
            Route::get('users', [AdminUserController::class, 'index'])
                ->middleware('permission:users.view')
                ->name('users.index');

            Route::post('users/{user}/role', [AdminUserController::class, 'updateRole'])
                ->middleware('permission:users.edit_permission')
                ->name('users.role');

            Route::get('roles', [RoleController::class, 'index'])
                ->middleware('permission:users.edit_permission')
                ->name('roles.index');

            Route::get('roles/{role}/edit', [RoleController::class, 'edit'])
                ->middleware('permission:users.edit_permission')
                ->name('roles.edit');

            Route::post('roles/{role}', [RoleController::class, 'update'])
                ->middleware('permission:users.edit_permission')
                ->name('roles.update');
        });
    });

require __DIR__ . '/auth.php';