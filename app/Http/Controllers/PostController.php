<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Dashboard feed
    public function dashboard()
    {
        $posts = Post::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('posts'));
    }

    // Show create post form
    public function create()
    {
        return view('posts.create');
    }

    // Store a new post (TEMP version: only image upload)
    public function store(Request $request)
    {
        $request->validate([
            'media' => 'required|image|max:4096',
            'caption' => 'nullable|string|max:500',
        ]);

        $path = $request->file('media')->store('posts', 'public');

        $topic = \App\Models\Topic::first();

        if (!$topic) {
            // Create a fallback topic so app doesn't break
            $topic = \App\Models\Topic::create([
                'name' => 'General',
                'display_date' => now(),
            ]);
        }   

        // TEMP: Assign topic_id = 1 until we build the logic
        $post = Post::create([
            'user_id' => auth()->id(),
            'topic_id' => $topic->id,
            'media_path' => $path,
            'media_type' => 'image',
            'caption' => $request->caption,
        ]);

        return redirect()->route('dashboard')
            ->with('status', 'Post created successfully!');
    }
}