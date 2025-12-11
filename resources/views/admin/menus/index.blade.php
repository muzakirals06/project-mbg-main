@extends('layouts.admin')

@section('title', 'Manage Menus - MBG Admin')

@section('content')
<!-- Header with Create Button -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <i class="bi bi-list-ul text-blue-600 text-3xl"></i> Manage Menus
        </h1>
        <p class="text-gray-600 mt-1">{{ $menus->count() }} menu(s) available</p>
    </div>
    <a href="{{ route('admin.menus.create') }}" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
        <i class="bi bi-plus-circle"></i> Create Menu
    </a>
</div>

<!-- Empty State -->
@if($menus->isEmpty())
    <div class="bg-linear-to-br from-blue-50 to-blue-100 rounded-xl p-12 text-center border border-blue-200">
        <i class="bi bi-inbox text-blue-300 text-6xl mb-4 block"></i>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">No Menus Yet</h3>
        <p class="text-gray-600 mb-6">Start by creating your first menu for the week</p>
        <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            <i class="bi bi-plus-circle"></i> Create First Menu
        </a>
    </div>
@else
    <!-- Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-blue-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Image</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Votes</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Creator</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($menus as $menu)
                        <tr class="hover:bg-blue-50 transition">
                            <!-- Image -->
                            <td class="px-6 py-4">
                                @if($menu->image_path)
                                    <img src="{{ asset('storage/' . $menu->image_path) }}" 
                                         alt="{{ $menu->name }}" 
                                         class="w-16 h-16 object-cover rounded-lg shadow-sm">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-image text-gray-400"></i>
                                    </div>
                                @endif
                            </td>

                            <!-- Name -->
                            <td class="px-6 py-4">
                                <h3 class="font-semibold text-gray-900">{{ $menu->name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($menu->description, 50) }}</p>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                    {{ $menu->date->format('M d, Y') }}
                                </span>
                            </td>

                            <!-- Votes -->
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-full font-semibold">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    {{ $menu->votes_count ?? 0 }}
                                </span>
                            </td>

                            <!-- Creator -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-linear-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                        {{ substr($menu->creator->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $menu->creator->name }}</span>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.menus.edit', $menu) }}" 
                                       class="inline-flex items-center gap-2 px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this menu?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm font-medium">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($menus->hasPages())
        <div class="mt-8">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold">{{ $menus->firstItem() }}</span> to 
                    <span class="font-semibold">{{ $menus->lastItem() }}</span> of 
                    <span class="font-semibold">{{ $menus->total() }}</span> results
                </p>
                <div class="flex gap-2">
                    @if($menus->onFirstPage())
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg">← Previous</span>
                    @else
                        <a href="{{ $menus->previousPageUrl() }}" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">← Previous</a>
                    @endif

                    @foreach($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                        @if($page == $menus->currentPage())
                            <span class="px-3 py-2 bg-blue-600 text-white rounded-lg font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($menus->hasMorePages())
                        <a href="{{ $menus->nextPageUrl() }}" class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">Next →</a>
                    @else
                        <span class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg">Next →</span>
                    @endif
                </div>
            </div>
        </div>
    @endif
@endif
@endsection
