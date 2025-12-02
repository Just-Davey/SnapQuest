<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(\App\Models\Post $post)
    {
        $user = auth()->user();

        // If the user already liked the post → UNLIKE
        $existingLike = $post->likes()->where('user_id', $user->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            return response()->json(['liked' => false, 'likes_count' => $post->likes()->count()]);
        }

        // Otherwise, LIKE it
        $post->likes()->create([
            'user_id' => $user->id
        ]);

        return response()->json(['liked' => true, 'likes_count' => $post->likes()->count()]);
    }

    public function likers(\App\Models\Post $post)
    {
        return response()->json([
            'users' => $post->likes()->with('user')->get()->map(function ($like) {
                return [
                    'username' => $like->user->username,
                    'avatar'   => $like->user->avatar,
                    'verified' => $like->user->verified,
                    'id'       => $like->user->id,
                ];
            })
        ]);
    }
}
