@extends('layouts.user')

@section('title', 'My Votes History - MBG')

@section('content')
<!-- Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3 mb-2">
        <i class="bi bi-clock-history text-blue-600"></i> My Votes History
    </h1>
    <p class="text-gray-600">View all your previous votes and choices</p>
</div>

@if($votes->count() > 0)
    <!-- Votes Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <!-- Table Header -->
                <thead class="bg-blue-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Vote Date</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Menu Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Menu Date</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Description</th>
                    </tr>
                </thead>
                <!-- Table Body -->
                <tbody class="divide-y divide-gray-200">
                    @foreach($votes as $vote)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700">{{ $vote->created_at->format('d M Y') }}</span>
                                <p class="text-xs text-gray-500">{{ $vote->created_at->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                    <i class="bi bi-check-circle"></i>
                                    {{ $vote->menu->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-700">{{ $vote->menu->date->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">{{ Str::limit($vote->menu->description, 50) ?? '-' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($votes->hasPages())
        <div class="mt-8">
            <div class="flex justify-center">
                {{ $votes->links('pagination::tailwind') }}
            </div>
        </div>
    @endif

@else
    <!-- Empty State -->
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-12 text-center">
        <i class="bi bi-inbox text-blue-400 text-6xl mb-4 block"></i>
        <h3 class="text-2xl font-bold text-blue-900 mb-2">No Votes Yet</h3>
        <p class="text-blue-700 mb-6">You haven't voted for any menus yet. Start voting now to see your history!</p>
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
            <i class="bi bi-hand-thumbs-up"></i>
            Start Voting Now
        </a>
    </div>
@endif
@endsection
