@extends('layouts.main')

@section('content')

<div class="flex items-center gap-6 mb-8">

    {{-- Avatar --}}
    <img 
        src="{{ asset('storage/avatars/' . auth()->user()->avatar) }}"
        class="w-32 h-32 rounded-full border-4 border-sqred"
    >

    <div>
        {{-- Username + verified badge --}}
        <h1 class="text-4xl font-bold text-sqred flex items-center gap-2">
            {{ auth()->user()->username }}

            @if(auth()->user()->verified)
                <span class="text-sqblue text-2xl">✔</span>
            @endif
        </h1>

        <p class="text-sqlight/70 text-lg mt-1">
            Streak: <span class="text-sqred font-bold">{{ auth()->user()->streak }}</span>
        </p>

        @if(auth()->user()->bio)
        <p class="text-sqlight/60 mt-2">
            {{ auth()->user()->bio }}
        </p>
        @endif
    </div>
</div>

@endsection
