<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = Admin::orderByDesc('created_at')->get();

        return view('admin.admins.index', [
            'admins' => $admins,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('status', 'Admin user created.');
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160', Rule::unique('admins', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $update = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $admin->update($update);

        return back()->with('status', 'Admin user updated.');
    }

    public function destroy(Admin $admin)
    {
        $currentId = Auth::guard('admin')->id();

        if ($admin->id === $currentId) {
            return back()->withErrors(['admin' => 'You cannot remove your own account.']);
        }

        if (Admin::count() <= 1) {
            return back()->withErrors(['admin' => 'At least one admin must remain.']);
        }

        $admin->delete();

        return back()->with('status', 'Admin user removed.');
    }
}
