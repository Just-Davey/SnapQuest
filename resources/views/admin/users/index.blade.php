@extends('layouts.main')

@section('content')

<h1 class="text-3xl font-bold text-sqred mb-6">Users</h1>

@if(session('status'))
    <div class="mb-4 text-sqred">
        {{ session('status') }}
    </div>
@endif

<table class="w-full text-left border-collapse">
    <thead class="bg-sqdeep text-sqlight">
        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Avatar</th>
            <th class="p-3">Username</th>
            <th class="p-3">Email</th>
            <th class="p-3">Role</th>
            <th class="p-3">Verified</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $user)
        <tr class="border-b border-sqdeep">
            <td class="p-3 text-sqlight">{{ $user->id }}</td>

            <td class="p-3">
                <img 
                    src="{{ asset('storage/avatars/' . $user->avatar) }}"
                    class="w-10 h-10 rounded-full"
                >
            </td>

            <td class="p-3 text-sqlight">{{ $user->username }}</td>
            <td class="p-3 text-sqlight">{{ $user->email }}</td>

            <td class="p-3 text-sqlight">
                <span class="text-sqred font-semibold">{{ $user->role }}</span>
            </td>

            <td class="p-3">
                @if($user->verified)
                    <span class="text-sqblue">✔</span>
                @else
                    <span class="text-sqlight/40">✖</span>
                @endif
            </td>

            <td class="p-3 flex gap-3">

                    <a href="{{ route('profile.view', $user) }}" 
                    class="text-sqblue hover:text-sqred font-semibold">
                        View Profile
                    </a>

                {{-- Edit Button --}}
                <a href="{{ route('admin.users.edit', $user) }}"
                class="text-sqblue hover:text-sqred font-semibold">
                    Edit
                </a>

                {{-- Delete Form --}}
                <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-500 hover:text-red-700 font-semibold">
                        Delete
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-6">
    {{ $users->links() }}
</div>

@endsection