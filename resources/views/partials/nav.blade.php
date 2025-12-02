<header class="bg-sqdeep px-6 py-4 border-b-2 border-sqblue flex justify-between items-center">
    {{-- Left side: Logo --}}
    <a href="{{ route('home') }}" 
       class="text-sqred text-2xl font-bold hover:opacity-80 transition">
        SnapQuest
    </a>

    {{-- Right side: Navigation Links --}}
    <nav class="space-x-6 text-sqlight/80 text-lg">

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.panel') }}"
                class="text-sqred font-semibold hover:opacity-80 transition">
                    Admin Panel
                </a>
            @endif
        @endauth

        {{-- Links for guests (not logged in) --}}
        @guest
            <a href="{{ route('login') }}" class="hover:text-sqred transition">Login</a>
            <a href="{{ route('register') }}" class="hover:text-sqred transition">Register</a>
        @endguest

        {{-- Links for logged-in users --}}
        @auth

        <a href="{{ route('posts.create') }}" 
            class="text-sqlight hover:text-sqred font-semibold px-3">
            + New Post
        </a>
            <a href="/dashboard" class="hover:text-sqred transition">Dashboard</a>

            <a href="{{ route('profile') }}" class="hover:text-sqred transition">Profile</a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button class="hover:text-sqred transition">
                    Logout
                </button>
            </form>
        @endauth

    </nav>
</header>