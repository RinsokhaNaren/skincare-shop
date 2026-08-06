<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'role' => ['required', 'in:administrator,manager,supplier,staff,customer'],
        ]);

        if (Auth::id() === $user->id && $request->role !== 'administrator') {
            return back()->with('error', 'You cannot remove your own administrator role.');
        }

        if ($user->id === 1 && Auth::id() !== 1) {
            return back()->with('error', 'You cannot change the main administrator account.');
        }

        $oldRoles = $user->getRoleNames()->values()->all();
        $newRole = $request->role;
        $user->syncRoles([$newRole]);
        $user->forceFill(['role' => $newRole])->save();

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
                    'id' => Auth::id(),
                    'name' => Auth::user()?->name,
                    'email' => Auth::user()?->email,
                ],
            ]
        );

        return back()->with('success', "Role for {$user->name} updated to {$newRole}.");
    }
}
