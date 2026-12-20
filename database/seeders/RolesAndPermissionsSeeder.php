<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ✅ Permissions (professional ecommerce style)
        // NOTE: these names must match the `permission:` middleware strings used in routes/web.php.
        $permissions = [
            // Products
            'products.view', 'products.create', 'products.edit', 'products.delete',
            // Categories
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            // Orders
            'orders.view', 'orders.edit', 'orders.update_status', 'orders.cancel',
            // Coupons
            'coupons.view', 'coupons.create', 'coupons.edit', 'coupons.delete',
            // Users
            'users.view', 'users.edit_role', 'users.edit_permission',
            // Reviews
            'reviews.view', 'reviews.edit', 'reviews.approve', 'reviews.delete',
            // Banners
            'banners.view', 'banners.edit',
            // Audit logs
            'audit.view',
            // Dashboard
            'dashboard.view',
            //blogs
            'blog.view', 'blog.create', 'blog.edit', 'blog.delete',
            // Checkout configuration & store settings — admin-only by default
            // (not granted to employee below), since these control payment
            // account numbers, shipping fees, and the USD→KHR exchange rate.
            'delivery-methods.view', 'delivery-methods.edit',
            'payment-methods.view', 'payment-methods.edit',
            'pickup-locations.view', 'pickup-locations.edit',
            'settings.view', 'settings.edit',
            // Brands — master data, same tier as categories
            'brands.view', 'brands.edit',
            // Stock management / operations — admin-only by default, since
            // these expose supplier/staff/customer contact info and let
            // anyone with access adjust stock ledgers.
            'suppliers.view', 'suppliers.edit',
            'staff.view', 'staff.edit',
            'customers.view', 'customers.edit',
            'warehouses.view', 'warehouses.edit',
            'purchases.view', 'purchases.create', 'purchases.delete',
            'sales.view', 'sales.create', 'sales.delete',
            'returns.view', 'returns.create', 'returns.delete',
            // Financial/stock reports — admin-only by default, same
            // reasoning as settings/payment-methods above.
            'reports.view',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // ✅ Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $employee = Role::firstOrCreate(['name' => 'employee']);
        $customer = Role::firstOrCreate(['name' => 'customer']);

        // ✅ Assign permissions to roles
        $admin->syncPermissions(Permission::all());

        $employee->syncPermissions([
            'dashboard.view',
            'products.view', 'products.create', 'products.edit',
            'categories.view', 'categories.create', 'categories.edit',
            'orders.view', 'orders.edit', 'orders.update_status', 'orders.cancel',
            'coupons.view',
            'reviews.view', 'reviews.edit', 'reviews.approve',
            'users.view',
        ]);

        $customer->syncPermissions([
            // customers typically don’t manage admin resources
        ]);

        // ✅ Create default admin account (edit email/password)
        $user = User::firstOrCreate(
            ['email' => 'admin@shop.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin12345'),
            ]
        );

        if (!$user->hasRole('admin')) {
            $user->assignRole('admin');
        }
    }
}