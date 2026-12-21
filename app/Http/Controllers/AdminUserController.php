<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $users = User::orderByRaw("FIELD(role, 'admin', 'jury', 'participant')")->orderBy('id')->get();

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'jury', 'participant'])],
        ]);

        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Нельзя снять роль администратора с самого себя.']);
        }

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Роль пользователя '.($user->full_name ?: $user->email).' изменена на «'.__('role.'.$data['role']).'».');
    }
}
