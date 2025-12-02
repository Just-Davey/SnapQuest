@extends('layouts.main')

@section('content')
<div class="max-w-lg mx-auto bg-sqdeep p-6 rounded-xl shadow-lg">

    <h1 class="text-2xl font-bold text-sqred mb-4 text-center">
        Create a New Post
    </h1>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="text-sqlight/70">Upload Image</label>
            <input type="file" name="media" required 
                   class="block w-full mt-1 text-sqlight bg-sqdark p-2 rounded">
        </div>

        <div>
            <label class="text-sqlight/70">Caption (optional)</label>
            <textarea name="caption" rows="3"
                      class="w-full bg-sqdark text-sqlight p-3 rounded"></textarea>
        </div>

        <button class="w-full bg-sqred text-sqlight py-2 rounded font-semibold">
            Post
        </button>
    </form>
</div>
@endsection