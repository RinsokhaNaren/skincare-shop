<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = \Spatie\Permission\Models\Role::orderBy('name')->get();

        // compute user counts safely
        $roles = $roles->map(function ($r) {
            $r->users_count = \App\Models\User::role($r->name)->count();
            return $r;
        });

        return view('admin.roles.index', compact('roles'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        // Group permissions by prefix (products.*, orders.*, etc.)
        $grouped = $permissions->groupBy(function ($p) {
            return explode('.', $p->name)[0];
        });

        return view('admin.roles.edit', compact('role','grouped','rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role->syncPermissions($data['permissions'] ?? []);
        return back()->with('success', 'Permissions updated.');
    }
}