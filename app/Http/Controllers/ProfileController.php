<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Your own profile
    public function showOwn()
    {
        return view('profile.show', [
            'user' => auth()->user()
        ]);
    }

    // View ANY user's profile (public to authenticated users)
    public function show(User $user)
    {
        // Load user's posts (latest first)
        $user->load(['posts' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        return view('profile.show', compact('user'));
    }
}
