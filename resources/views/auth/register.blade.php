@extends('layouts.login_main')

@section('content')
<h1 class="text-3xl font-bold text-sqred mb-6 text-center">
    Create Your Account
</h1>

<form method="POST" action="{{ route('register') }}" class="space-y-5">
    @csrf

    <div>
        <label class="block mb-1 text-sqlight/80">Username</label>
        <input type="text" name="username" required
               class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <div>
        <label class="block mb-1 text-sqlight/80">Email</label>
        <input type="email" name="email" required
               class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <div>
        <label class="block mb-1 text-sqlight/80">Password</label>
        <input type="password" name="password" required
               class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <div>
        <label class="block mb-1 text-sqlight/80">Confirm Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full px-4 py-2 rounded bg-sqdark text-sqlight border border-sqblue focus:border-sqred outline-none">
    </div>

    <button type="submit"
            class="w-full bg-sqred text-sqlight font-semibold py-2 rounded hover:opacity-90 transition">
        Register
    </button>

    <p class="text-center text-sqlight/60 mt-4">
        Already have an account?
        <a href="{{ route('login') }}" class="text-sqred hover:opacity-80">
            Login here
        </a>
    </p>
</form>
@endsection