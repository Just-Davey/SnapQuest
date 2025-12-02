@extends('layouts.login_main')

@section('content')
<h1 class="text-3xl font-bold text-sqred mb-6 text-center">
    Login to SnapQuest
</h1>

@if (session('status'))
    <div class="mb-4 text-sqred text-center">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    <div>
        <label class="block mb-1 text-sqlight/80">Email or Username</label>
        <input 
            type="text" 
            name="login" 
            required autofocus
            placeholder="yourname or example@mail.com"
            class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <div>
        <label class="block mb-1 text-sqlight/80">Password</label>
        <input 
            type="password" 
            name="password" 
            required
            class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <button type="submit"
            class="w-full bg-sqred text-sqlight font-semibold py-2 rounded hover:opacity-90 transition">
        Login
    </button>

    <p class="text-center text-sqlight/60 mt-4">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-sqred hover:opacity-80">
            Register here
        </a>
    </p>
</form>
@endsection