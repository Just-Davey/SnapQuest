@extends('layouts.main')

@section('content')

<div class="max-w-5xl mx-auto text-sqlight">   {{-- wider screen --}}

    {{-- Main Profile Container --}}
    <div class="bg-sqdeep p-8 rounded-2xl shadow-xl mb-10">

        {{-- Header: Avatar + Username --}}
        <div class="flex items-center gap-8 mb-10">

            {{-- Avatar --}}
            <img 
                src="{{ asset('storage/avatars/' . $user->avatar) }}"
                class="w-36 h-36 rounded-full border-4 border-sqred shadow-md"
            >

            <div class="flex-1">

                {{-- Username + verified badge --}}
                <h1 class="text-4xl font-bold text-sqred flex items-center gap-2">
                    {{ $user->username }}

                    @if($user->verified)
                        <span class="text-sqblue text-2xl">✔</span>
                    @endif
                </h1>

                {{-- Last Seen --}}
                <p class="text-sqlight/60 mt-2">
                    Last seen:
                    <span class="text-sqlight/80">
                        {{ $user->last_seen ? $user->last_seen->diffForHumans() : 'Recently active' }}
                    </span>
                </p>

                {{-- Role --}}
                <p class="text-sqred text-sm uppercase tracking-wide mt-1">
                    {{ $user->role }}
                </p>

            </div>

        </div>

        {{-- Stats Section (Streak + Max Streak) --}}
        <div class="grid grid-cols-2 gap-6 mb-10">

            {{-- Streak --}}
            <div class="bg-sqdark rounded-xl p-6 shadow-lg text-center">
                <h2 class="text-4xl font-bold text-sqred">{{ $user->streak }}</h2>
                <p class="text-sqlight/70 mt-1 text-lg">Current Streak</p>
            </div>

            {{-- Max Streak --}}
            <div class="bg-sqdark rounded-xl p-6 shadow-lg text-center">
                <h2 class="text-4xl font-bold text-sqblue">{{ $user->max_streak }}</h2>
                <p class="text-sqlight/70 mt-1 text-lg">Max Streak</p>
            </div>

        </div>

        {{-- Bio Section --}}
        <div class="bg-sqdark p-6 rounded-xl shadow-lg mb-6">
            <h3 class="text-2xl font-semibold text-sqred mb-3">Bio</h3>
            <p class="text-sqlight/70 leading-relaxed text-lg">
                {{ $user->bio ?: 'This user has not written a bio yet.' }}
            </p>
        </div>

    </div>

    {{-- Posts Section --}}
{{-- Posts Section --}}
<div class="bg-sqdeep p-8 rounded-2xl shadow-xl">
    <h3 class="text-3xl font-bold text-sqred mb-6">Posts</h3>

    @if ($user->posts->count() === 0)

        <p class="text-sqlight/60 italic">
            This user has no posts yet.
        </p>

    @else

        {{-- 3-Column Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

            @foreach ($user->posts as $post)
                <div 
                    class="bg-sqdark p-4 rounded-xl shadow-lg hover:shadow-2xl transition"
                    x-data="{
                        liked: {{ $post->likedBy(auth()->user()) ? 'true' : 'false' }},
                        likesCount: {{ $post->likes->count() }},
                        toggleLike() {
                            fetch('{{ route('posts.like', $post) }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                this.liked = data.liked;
                                this.likesCount = data.likes_count;
                            });
                        }
                    }"
                >

                    {{-- Username --}}
                    <p class="text-sqlight font-semibold mb-1">
                        {{ $user->username }}
                    </p>

                    {{-- Topic Name --}}
                    <p class="text-sqlight/60 italic mb-3">
                        "{{ $post->topic->name }}"
                    </p>

                    <img 
                        src="{{ asset('storage/' . $post->media_path) }}"
                        class="cursor-pointer"
                        @click="$dispatch('open-post-modal', { post: @js([
                        'id' => $post->id,
                        'media_path' => $post->media_path,
                        'caption' => $post->caption,
                        'likes_count' => $post->likes->count(),
                        'liked' => $post->likedBy(auth()->user()),
                        'time' => $post->created_at->diffForHumans(),
                        'topic' => [
                            'name' => $post->topic->name,
                        ],
                        'user' => [
                            'id' => $post->user->id,
                            'username' => $post->user->username,
                            'avatar' => $post->user->avatar,
                        ],
                    ]) })"
                    >

                    {{-- Likes --}}
                    <div class="flex items-center gap-2 mb-2">

                        {{-- Heart Icon --}}
                        <button @click="toggleLike()" class="focus:outline-none">

                            {{-- Filled Heart --}}
                            <svg 
                                x-show="liked"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                class="w-6 h-6 text-sqred fill-current cursor-pointer"
                            >
                                <path d="M11.995 21.35l-1.45-1.32C5.4 15.36 2 12.27 2 8.5 
                                         2 6.01 4.01 4 6.5 4c1.74 0 3.41.81 4.495 2.09C12.59 4.81 
                                         14.26 4 16 4 18.49 4 20.5 6.01 20.5 8.5c0 3.77-3.4 6.86-8.045 
                                         11.54l-.46.41z"/>
                            </svg>

                            {{-- Outline Heart --}}
                            <svg 
                                x-show="!liked"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                class="w-6 h-6 text-sqlight cursor-pointer"
                            >
                                <path stroke="currentColor" stroke-width="1.8"
                                      d="M12.1 20.3l-.1.1-.1-.1C7.14 15.92 4 12.98 4 9.5
                                         4 7.5 5.5 6 7.5 6c1.54 0 3.04.99 3.57 2.36h1.86C13.46 6.99 
                                         14.96 6 16.5 6 18.5 6 20 7.5 20 9.5c0 3.48-3.14 6.42-7.9 
                                         10.8z"/>
                            </svg>

                        </button>

                        {{-- Likes Count --}}
                        <span 
                            class="text-sqlight cursor-pointer hover:text-sqred"
                            @click="$dispatch('open-likes-modal', { postId: {{ $post->id }} })"
                        >
                            <span x-text="likesCount"></span> likes
                        </span>

                    </div>

                    {{-- Caption --}}
                    <p class="text-sqlight/80 text-sm">
                        {{ $post->caption ?? '' }}
                    </p>

                    {{-- Timestamp --}}
                    <p class="text-sqlight/40 text-xs mt-2">
                        Posted {{ $post->created_at->diffForHumans() }}
                    </p>

                </div>
            @endforeach

        </div>

    @endif
</div>


</div>

@endsection
