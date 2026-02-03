<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:user,admin,super_admin'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_update',
            'description' => 'Memperbarui data user: ' . $user->email,
            'properties' => ['target_user_id' => $user->id, 'role' => $user->role],
        ]);

        return redirect()->route('super_admin.users')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('super_admin.users')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'user_delete',
            'description' => 'Menghapus user: ' . $email,
            'properties' => ['deleted_email' => $email],
        ]);

        return redirect()->route('super_admin.users')->with('success', 'User berhasil dihapus.');
    }
}

