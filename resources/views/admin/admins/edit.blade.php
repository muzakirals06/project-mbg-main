@extends('layouts.admin')

@section('title', 'Edit Admin - MBG')

@section('content')
<!-- Header -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <i class="bi bi-pencil text-blue-600 text-3xl"></i> Edit Admin
        </h1>
    </div>
    <a href="{{ route('admin.admins.index') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-8">
        <form action="{{ route('admin.admins.update', $admin) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('name') border-red-500 @enderror" 
                       id="name" name="name" value="{{ old('name', $admin->name) }}" placeholder="Enter admin name" required>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Address <span class="text-red-500">*</span>
                </label>
                <input type="email" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('email') border-red-500 @enderror" 
                       id="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="Enter email address" required>
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>
                <input type="password" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition @error('password') border-red-500 @enderror" 
                       id="password" name="password" placeholder="Leave blank to keep current password">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500">Leave blank to keep current password</p>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                    Confirm Password
                </label>
                <input type="password" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition" 
                       id="password_confirmation" name="password_confirmation" placeholder="Re-enter password">
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    <i class="bi bi-save"></i> Update Admin
                </button>
                <a href="{{ route('admin.admins.index') }}" class="flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
