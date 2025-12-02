<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::orderBy('id', 'asc')->paginate(12);
        return view('admin.users.index', compact('users'));
    }

    // Edit user page
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'role' => 'required|string|in:user,admin',
            'verified' => 'required|boolean',
        ]);

        $user->update([
            'username' => $request->username,
            'email'    => $request->email,
            'role'     => $request->role,
            'verified' => $request->verified,
            'bio'      => $request->bio ?? '',
        ]);

        return redirect()->route('admin.users')->with('status', 'User updated successfully.');
    }

    // Delete user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('status', 'User deleted.');
    }
}
