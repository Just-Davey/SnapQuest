<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnapQuest</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- SnapQuest custom colors --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sqdark: '#1A1A2E',
                        sqdeep: '#16213E',
                        sqblue: '#0F3460',
                        sqred:  '#E94560',
                        sqlight: '#F5F5F5',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-sqdark text-sqlight font-sans">

    {{-- Navigation --}}
    @include('partials.nav')

    {{-- Main Content --}}
    <main class="px-6 py-10">
        @yield('content')
    </main>


<!-- Likes Modal -->
<div 
    x-data="{ open: false, users: [] }"
    x-on:open-likes-modal.window="
        open = true; 
        fetch('/posts/' + $event.detail.postId + '/likers')
            .then(res => res.json())
            .then(data => users = data.users);
    "
    x-show="open"
    style="display: none"
    class="fixed inset-0 bg-black/70 flex items-center justify-center z-50"
>

    <div 
        class="bg-sqdeep p-6 rounded-2xl w-full max-w-md shadow-xl relative"
        @click.outside="open = false"
    >
        <h2 class="text-2xl font-bold text-sqred mb-4">Liked by</h2>

        <template x-if="users.length === 0">
            <p class="text-sqlight/60 text-center">No likes yet.</p>
        </template>

        <div class="space-y-3 max-h-80 overflow-y-auto">

            <template x-for="u in users" :key="u.id">
                <a :href="'/profile/' + u.id"
                   class="flex items-center gap-3 p-2 rounded-lg hover:bg-sqdark transition">

                    <img 
                        :src="'/storage/avatars/' + u.avatar"
                        class="w-10 h-10 rounded-full border border-sqred"
                    >

                    <span class="text-sqlight font-medium">
                        <span x-text="u.username"></span>

                        <span x-show="u.verified" class="text-sqblue">✔</span>
                    </span>
                </a>
            </template>

        </div>

        <button
            @click="open = false"
            class="absolute top-3 right-3 text-sqlight/70 hover:text-sqred text-xl"
        >
            ✕
        </button>
    </div>
</div>


    @yield('scripts')
<x-post-modal />
</body>
</html>