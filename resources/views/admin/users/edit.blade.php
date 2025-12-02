@extends('layouts.main')

@section('content')

<h1 class="text-3xl font-bold text-sqred mb-6">Edit User</h1>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
    @csrf

    <div>
        <label class="block text-sqlight/80">Username</label>
        <input type="text" name="username" value="{{ $user->username }}"
               class="w-full bg-sqdark text-sqlight px-4 py-2 rounded border border-sqblue">
    </div>

    <div>
        <label class="block text-sqlight/80">Email</label>
        <input type="email" name="email" value="{{ $user->email }}"
               class="w-full bg-sqdark text-sqlight px-4 py-2 rounded border border-sqblue">
    </div>

    <div>
        <label class="block text-sqlight/80">Role</label>
        <select name="role"
                class="w-full bg-sqdark text-sqlight px-4 py-2 rounded border border-sqblue">
            <option value="user" @if($user->role === 'user') selected @endif>User</option>
            <option value="admin" @if($user->role === 'admin') selected @endif>Admin</option>
        </select>
    </div>

    <div>
        <label class="block text-sqlight/80">Verified</label>
        <select name="verified"
                class="w-full bg-sqdark text-sqlight px-4 py-2 rounded border border-sqblue">
            <option value="0" @if(!$user->verified) selected @endif>No</option>
            <option value="1" @if($user->verified) selected @endif>Yes</option>
        </select>
    </div>

    <div>
        <label class="block text-sqlight/80">Bio</label>
        <textarea name="bio" class="w-full p-3 bg-sqdark text-sqlight border border-sqblue rounded">
            {{ $user->bio }}
        </textarea>
    </div>

    <button class="w-full bg-sqred text-sqlight font-bold py-2 rounded hover:opacity-80">
        Save Changes
    </button>

</form>

<form method="POST" action="{{ route('admin.users.delete', $user) }}" class="mt-6">
    @csrf
    @method('DELETE')

    <button class="w-full bg-red-800 text-sqlight py-2 rounded hover:opacity-80">
        Delete User
    </button>
</form>

@endsection