<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $this->ensureSuperAdmin();

        $admins = Admin::latest()->get();

        return view('admin.manage-admins', compact('admins'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'email', 'max:255', 'unique:admins,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,super_admin'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Admin::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Admin account created successfully.');
    }

    public function updatePassword(Request $request, Admin $admin)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated for ' . ($admin->name ?: $admin->username) . '.');
    }

    public function updateStatus(Request $request, Admin $admin)
    {
        $this->ensureSuperAdmin();

        if ($admin->id === auth('admin')->id() && !$request->boolean('is_active')) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $admin->update([
            'role' => $request->input('role', $admin->role) === 'super_admin' ? 'super_admin' : 'admin',
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Admin account updated.');
    }

    private function ensureSuperAdmin(): void
    {
        abort_unless(auth('admin')->user()?->isSuperAdmin(), 403);
    }
}
