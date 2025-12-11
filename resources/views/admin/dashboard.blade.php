@extends('layouts.admin')

@section('title', 'Admin Dashboard - MBG')

@section('content')
<!-- Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
        <i class="bi bi-speedometer2 text-blue-600 text-3xl"></i> Dashboard
    </h1>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Menus Card -->
    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-md p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-blue-100 text-sm font-medium mb-1">Total Menus</p>
                <h2 class="text-4xl font-bold">{{ $totalMenus }}</h2>
            </div>
            <i class="bi bi-menu-button-wide text-5xl text-blue-200 opacity-50"></i>
        </div>
        <p class="text-blue-100 text-xs mt-4">Menu items created</p>
    </div>

    <!-- Total Votes Card -->
    <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-xl shadow-md p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-green-100 text-sm font-medium mb-1">Total Votes</p>
                <h2 class="text-4xl font-bold">{{ $totalVotes }}</h2>
            </div>
            <i class="bi bi-graph-up text-5xl text-green-200 opacity-50"></i>
        </div>
        <p class="text-green-100 text-xs mt-4">All votes combined</p>
    </div>

    <!-- Today's Votes Card -->
    <div class="bg-gradient-to-br from-cyan-600 to-cyan-700 rounded-xl shadow-md p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-cyan-100 text-sm font-medium mb-1">Today's Votes</p>
                <h2 class="text-4xl font-bold">{{ $todayVotes }}</h2>
            </div>
            <i class="bi bi-calendar-check text-5xl text-cyan-200 opacity-50"></i>
        </div>
        <p class="text-cyan-100 text-xs mt-4">Votes received today</p>
    </div>
</div>

<!-- Upcoming Menus Section -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <!-- Header -->
    <div class="bg-blue-50 border-b border-gray-200 px-6 py-4">
        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-calendar3 text-blue-600"></i> Upcoming Menus
        </h3>
    </div>

    <!-- Content -->
    <div class="p-6">
        @if($upcomingMenus->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Menu Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Votes</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Created By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($upcomingMenus as $menu)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-4 py-4">
                                    <span class="font-semibold text-gray-900">{{ $menu->name }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="text-gray-700">{{ $menu->date->format('d M Y') }}</span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                                        <i class="bi bi-hand-thumbs-up"></i> {{ $menu->votes_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-linear-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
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
        @else
            <div class="text-center py-8">
                <i class="bi bi-inbox text-gray-300 text-4xl mb-3 block"></i>
                <p class="text-gray-600 mb-4">No upcoming menus yet.</p>
                <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    <i class="bi bi-plus-circle"></i> Create First Menu
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
