@extends('layouts.main')

@section('content')

<h1 class="text-4xl font-bold text-sqred mb-8">Admin Panel</h1>

{{-- Grid layout --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    {{-- Users Card --}}
    <a href="{{ route('admin.users') }}"
       class="bg-sqdark rounded-xl p-6 border border-sqblue hover:border-sqred transition group">
        
        <h2 class="text-2xl font-semibold text-sqred mb-3">Users</h2>

        <p class="text-sqlight/70 mb-4">
            Manage user accounts, roles, verification and banned users.
        </p>

        <div class="text-sqred font-bold group-hover:underline">
            Go to users →
        </div>
    </a>

    {{-- More cards will be added here later --}}
    {{-- Example: Posts, Reports, Daily Challenges, etc. --}}

</div>

@endsection
