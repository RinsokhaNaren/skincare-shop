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
        $permissions = [
            // Products
            'products.view', 'products.create', 'products.edit', 'products.delete',
            // Categories
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            // Orders
            'orders.view', 'orders.update_status', 'orders.cancel',
            // Coupons
            'coupons.view', 'coupons.create', 'coupons.edit', 'coupons.delete',
            // Users
            'users.view', 'users.edit_role', 'users.edit_permission',
            // Reviews
            'reviews.view', 'reviews.approve', 'reviews.delete',
            // Dashboard
            'dashboard.view',
            //blogs
            'blog.view', 'blog.create', 'blog.edit', 'blog.delete',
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
            'orders.view', 'orders.update_status',
            'coupons.view',
            'reviews.view', 'reviews.approve',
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