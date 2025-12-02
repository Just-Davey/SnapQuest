@extends('layouts.main')

@section('content')

<h1 class="text-3xl font-bold text-sqred mb-6">Feed</h1>

<div class="flex flex-col gap-10 max-w-xl mx-auto">

    @foreach($posts as $post)

        <div class="bg-sqdeep rounded-xl shadow-lg p-4"
             x-data="{
                liked: {{ $post->likedBy(auth()->user()) ? 'true' : 'false' }},
                likesCount: {{ $post->likes->count() }},

                async toggleLike() {
                    const res = await fetch('{{ route('posts.like', $post) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    if (!res.ok) return;

                    const data = await res.json();
                    this.liked = data.liked;
                    this.likesCount = data.likes_count;
                }
             }"
        >

            {{-- Top section: avatar + username --}}
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('profile.view', $post->user) }}">
                    <img src="{{ asset('storage/avatars/' . $post->user->avatar) }}"
                         class="w-10 h-10 rounded-full border-2 border-sqred">
                </a>

                <a href="{{ route('profile.view', $post->user) }}"
                   class="text-sqlight font-semibold hover:text-sqred">
                    {{ $post->user->username }}
                </a>
            </div>

            {{-- Topic name --}}
            <p class="text-sqlight/60 italic mb-3 ml-14">
                "{{ $post->topic->name }}"
            </p>

            {{-- Post media (double-click to like) --}}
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

            {{-- Caption + like section --}}
            <div class="flex flex-col gap-2">

                {{-- Likes --}}
                <div class="flex items-center gap-2">

                    {{-- Heart Icon --}}
                    <button @click="toggleLike()" class="focus:outline-none">

                        {{-- Filled heart when liked --}}
                        <svg x-show="liked"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             class="w-7 h-7 text-sqred fill-current">
                            <path d="M11.995 21.35l-1.45-1.32C5.4 15.36 2 12.27 2 8.5 
                                     2 6.01 4.01 4 6.5 4c1.74 0 3.41.81 4.495 2.09C12.59 4.81 
                                     14.26 4 16 4 18.49 4 20.5 6.01 20.5 8.5c0 3.77-3.4 6.86-8.045 
                                     11.54l-.46.41z"/>
                        </svg>

                        {{-- Outline heart when NOT liked --}}
                        <svg x-show="!liked"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             class="w-7 h-7 text-sqlight">
                            <path stroke="currentColor" stroke-width="1.8"
                                  d="M12.1 20.3l-.1.1-.1-.1C7.14 15.92 4 12.98 4 9.5
                                     4 7.5 5.5 6 7.5 6c1.54 0 3.04.99 3.57 2.36h1.86C13.46 6.99 
                                     14.96 6 16.5 6 18.5 6 20 7.5 20 9.5c0 3.48-3.14 6.42-7.9 
                                     10.8z"/>
                        </svg>
                    </button>

                    {{-- Likes count --}}
                    <span 
                        class="ml-2 text-sqlight cursor-pointer hover:text-sqred"
                        @click="$dispatch('open-likes-modal', { postId: {{ $post->id }} })"
                    >
                        <span x-text="likesCount"></span> likes
                    </span>
                </div>

                {{-- Caption --}}
                <p class="text-sqlight/70">
                    <a href="{{ route('profile.view', $post->user) }}"
                       class="font-semibold text-sqlight hover:text-sqred">
                        {{ $post->user->username }}
                    </a>
                    {{ $post->caption }}
                </p>
            </div>

        </div>

    @endforeach

</div>

@endsection
