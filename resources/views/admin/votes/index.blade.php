@extends('layouts.admin')

@section('title', 'Votes Result - MBG')

@section('content')
<!-- Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
        <i class="bi bi-bar-chart text-blue-600 text-3xl"></i> Votes Result
    </h1>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <form action="{{ route('admin.votes.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Date Filter -->
            <div>
                <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">Filter by Date</label>
                <input type="date" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition" 
                       id="date" name="date" value="{{ request('date') }}">
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit" class="flex-1 flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('admin.votes.index') }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Votes Table -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-6">
        @if($menus->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">Menu Name</th>
                            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-4 py-4 text-center text-sm font-semibold text-gray-700">Total Votes</th>
                            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">Created By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($menus as $menu)
                            <tr class="hover:bg-blue-50 transition">
                                <!-- Menu Info -->
                                <td class="px-4 py-4">
                                    <h3 class="font-semibold text-gray-900">{{ $menu->name }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($menu->description, 50) }}</p>
                                </td>

                                <!-- Date -->
                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                        {{ $menu->date->format('M d, Y') }}
                                    </span>
                                </td>

                                <!-- Total Votes -->
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-full font-semibold">
                                        <i class="bi bi-hand-thumbs-up"></i> {{ $menu->votes_count }}
                                    </span>
                                </td>

                                <!-- Created By -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                            {{ substr($menu->creator->name, 0, 1) }}
                                        </div>
                                        <span class="text-gray-700">{{ $menu->creator->name }}</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($menus->hasPages())
                <div class="mt-8 px-4 py-4 border-t border-gray-200">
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
        @else
            <div class="text-center py-12">
                <i class="bi bi-inbox text-gray-300 text-5xl mb-4 block"></i>
                <p class="text-gray-600 text-lg">No menus found.</p>
            </div>
        @endif
    </div>
</div>
@endsection
