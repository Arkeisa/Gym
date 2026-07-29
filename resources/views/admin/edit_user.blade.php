@extends('layouts.app')

@section('title', 'Edit User - Gym Admin')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12 mt-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-2xl font-extrabold text-gray-900 text-center mb-8">Edit User</h2>
        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <ul class="list-disc list-inside text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{ url('dash/update_user', $user->id) }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control w-full" required>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">Last Name</label>
                <input type="text" name="lastname" value="{{ old('lastname', $user->lastname) }}" class="form-control w-full" required>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control w-full" required>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">Role</label>
                <select name="role" class="form-control w-full" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->slug }}" {{ $user->hasRole($role->slug) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">New Password (optional)</label>
                <input type="password" name="password" class="form-control w-full" placeholder="Minimum 6 characters">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control w-full" placeholder="Confirm password">
            </div>
            <div class="flex justify-between gap-4">
                <button type="submit" class="btn btn-primary flex-1">Save Changes</button>
                <a href="/dash" class="btn btn-outline-secondary flex-1 text-center">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
