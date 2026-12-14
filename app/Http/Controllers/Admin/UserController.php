<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Load roles to avoid extra queries in blade
        $users = User::with('roles')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:admin,employee,customer'],
        ]);

        // ✅ Professional protection: don't let admin demote themselves
        if (auth()->id() === $user->id && $request->role !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin role.');
        }

        // ✅ Optional: protect the first admin account (id=1) from changes
        // If you don’t want this, you can delete this block.
        if ($user->id === 1 && auth()->id() !== 1) {
            return back()->with('error', 'You cannot change the main admin account.');
        }

        $oldRoles = $user->getRoleNames()->values()->all(); // ["admin"] etc.
        $newRole = $request->role;

        // ✅ Assign role (Spatie)
        $user->syncRoles([$newRole]);

        // ✅ Audit log
        AuditLogger::log(
            action: 'user.role_updated',
            entityType: 'User',
            entityId: $user->id,
            meta: [
                'old_roles' => $oldRoles,
                'new_role' => $newRole,
                'target_user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'by' => [
                    'id' => auth()->id(),
                    'name' => auth()->user()?->name,
                    'email' => auth()->user()?->email,
                ],
            ]
        );

        return back()->with('success', "Role for {$user->name} updated to {$newRole}.");
    }
}