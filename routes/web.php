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

use App\Http\Controllers\Admin\AdminDashboardController;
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
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\DeliveryMethodController;
use App\Http\Controllers\Admin\PaymentMethodController;

/*
|--------------------------------------------------------------------------
| Public Store
|--------------------------------------------------------------------------
*/
Route::get('/', [StoreController::class, 'home'])->name('home');

Route::get('/products', [StoreController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [StoreController::class, 'show'])->name('products.show');

Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->hasAnyRole(['admin', 'employee', 'administrator', 'manager', 'staff'])) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->name('dashboard');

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
| Authenticated Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Account pages (optional)
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');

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
            ->name('brands.index');

        Route::get('brands/create', [BrandController::class, 'create'])
            ->name('brands.create');

        Route::post('brands', [BrandController::class, 'store'])
            ->name('brands.store');

        Route::get('brands/{brand}/edit', [BrandController::class, 'edit'])
            ->name('brands.edit');

        Route::put('brands/{brand}', [BrandController::class, 'update'])
            ->name('brands.update');

        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])
            ->name('brands.destroy');

                /*
        |--------------------------------------------------------------------------
        | Stock Management / Operations
        |--------------------------------------------------------------------------
        */

        // Suppliers
        Route::resource('suppliers', SupplierController::class)
            ->names('suppliers');

        // Staff
        Route::resource('staff', StaffController::class)
            ->names('staff');

        // Customers
        Route::resource('customers', CustomerController::class)
            ->names('customers');

        // Warehouses
        Route::resource('warehouses', WarehouseController::class)
            ->names('warehouses');

        // Purchases
        Route::resource('purchases', PurchaseController::class)
            ->names('purchases');

        // Sales
        Route::resource('sales', SaleController::class)
            ->names('sales');

        // Returns
        Route::resource('returns', ReturnController::class)
            ->names('returns');

        Route::resource('delivery-methods', DeliveryMethodController::class)
            ->names('delivery-methods');

        Route::resource('payment-methods', PaymentMethodController::class)
            ->names('payment-methods');

        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('seo', [SeoController::class, 'update'])->name('seo.update');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::get('reports/stock', [ReportController::class, 'stock'])
            ->name('reports.stock');

        Route::get('reports/purchases', [ReportController::class, 'purchases'])
            ->name('reports.purchases');

        Route::get('reports/sales', [ReportController::class, 'sales'])
            ->name('reports.sales');

        Route::get('reports/returns', [ReportController::class, 'returns'])
            ->name('reports.returns');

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