<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\UserRole;

class UserController extends Controller
{
    public function index()
    {
        $users = User::when(request('search'), fn($q) => $q
                ->where('name', 'like', '%' . request('search') . '%')
                ->orWhere('email', 'like', '%' . request('search') . '%'))
            ->when(request('role'), fn($q) => $q->where('role', request('role')))
            ->latest()
            ->paginate(20);

        $roles = UserRole::cases();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $user->load('orders');
        return view('admin.users.show', compact('user'));
    }

    public function toggleActive(User $user)
    {
        if ($user->role === UserRole::ADMIN->value && $user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Không thể vô hiệu hóa tài khoản của chính mình.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Trạng thái tài khoản đã được cập nhật.');
    }

    public function updateRole(User $user)
    {
        request()->validate(['role' => 'required|in:customer,admin,staff']);

        $user->update(['role' => request('role')]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Phân quyền đã được cập nhật.');
    }
}
