<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Notification;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(12);

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,client,freelancer',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return back()->with('error', 'You cannot remove your own admin role.');
        }

        $oldRole = $user->role;

        $user->update([
            'role' => $request->role,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'User Role Updated',
            'description' => auth()->user()->name . ' changed ' . $user->name . ' role from ' . $oldRole . ' to ' . $user->role . '.',
            'type' => 'admin',
            'icon' => '🛡️',
            'color' => 'bg-indigo-600',
            'url' => '/admin/users',
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Role Updated',
            'message' => 'Your account role was updated to ' . ucfirst($user->role) . '.',
            'type' => 'account',
            'url' => '/dashboard',
        ]);

        return back()->with('success', 'User role updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,busy,offline,blocked',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id() && $request->status === 'blocked') {
            return back()->with('error', 'You cannot block your own account.');
        }

        $oldStatus = $user->status;

        $user->update([
            'status' => $request->status,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'User Status Updated',
            'description' => auth()->user()->name . ' changed ' . $user->name . ' status from ' . ($oldStatus ?? 'none') . ' to ' . $user->status . '.',
            'type' => 'admin',
            'icon' => '👤',
            'color' => $user->status === 'blocked' ? 'bg-red-600' : 'bg-green-600',
            'url' => '/admin/users',
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Account Status Updated',
            'message' => 'Your account status was updated to ' . ucfirst($user->status) . '.',
            'type' => 'account',
            'url' => '/dashboard',
        ]);

        return back()->with('success', 'User status updated successfully.');
    }
}