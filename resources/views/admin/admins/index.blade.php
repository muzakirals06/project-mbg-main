@extends('layouts.admin')

@section('title', 'Admin Management - MBG')

@section('content')
<!-- Header with Create Button -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <i class="bi bi-people text-blue-600 text-3xl"></i> Admin Management
        </h1>
        <p class="text-gray-600 mt-1">{{ $admins->count() }} admin(s) found</p>
    </div>
    <a href="{{ route('admin.admins.create') }}" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
        <i class="bi bi-plus-circle"></i> Create Admin
    </a>
</div>

<!-- Empty State -->
@if($admins->isEmpty())
    <div class="bg-linear-to-br from-blue-50 to-blue-100 rounded-xl p-12 text-center border border-blue-200">
        <i class="bi bi-inbox text-blue-300 text-6xl mb-4 block"></i>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Admins Yet</h3>
        <p class="text-gray-600 mb-6">Start by creating your first admin user</p>
        <a href="{{ route('admin.admins.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            <i class="bi bi-plus-circle"></i> Create First Admin
        </a>
    </div>
@else
    <!-- Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-blue-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Created At</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($admins as $admin)
                        <tr class="hover:bg-blue-50 transition">
                            <!-- Name -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($admin->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $admin->name }}</p>
                                        @if($admin->id === Auth::id())
                                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full">You (Current)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4">
                                <p class="text-gray-700">{{ $admin->email }}</p>
                            </td>

                            <!-- Created At -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                    {{ $admin->created_at->format('M d, Y') }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.admins.edit', $admin) }}" 
                                       class="inline-flex items-center gap-2 px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    @if($admin->id !== Auth::id())
                                        <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this admin?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm font-medium">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($admins->hasPages())
        <div class="mt-8">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold">{{ $admins->firstItem() }}</span> to 
                    <span class="font-semibold">{{ $admins->lastItem() }}</span> of 
                    <span class="font-semibold">{{ $admins->total() }}</span> results
                </p>
                <div class="flex gap-2">
                    @if($admins->onFirstPage())
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg">← Previous</span>
                    @else
                        <a href="{{ $admins->previousPageUrl() }}" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">← Previous</a>
                    @endif

                    @foreach($admins->getUrlRange(1, $admins->lastPage()) as $page => $url)
                        @if($page == $admins->currentPage())
                            <span class="px-3 py-2 bg-blue-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($admins->hasMorePages())
                        <a href="{{ $admins->nextPageUrl() }}" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">Next →</a>
                    @else
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg">Next →</span>
                    @endif
                </div>
            </div>
        </div>
    @endif
@endif
@endsection
