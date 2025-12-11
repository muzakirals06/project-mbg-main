@extends('layouts.user')

@section('title', 'Dashboard - MBG')

@section('content')
<!-- Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3 mb-2">
        <i class="bi bi-heart-fill text-blue-600"></i> Vote for Tomorrow's Menu
    </h1>
    <p class="text-gray-600">Choose your favorite menu for <span class="font-semibold">{{ \Carbon\Carbon::tomorrow()->format('l, d F Y') }}</span></p>
</div>

<!-- Current Vote Info -->
@if($userVote)
    <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg flex items-start gap-3">
        <i class="bi bi-check-circle text-blue-600 text-xl mt-0.5"></i>
        <div>
            <p class="text-blue-800 font-medium">✓ Vote Recorded!</p>
            <p class="text-blue-700">Your current vote is for <strong>{{ $userVote->menu->name }}</strong>. You can change your vote anytime by selecting a different menu below.</p>
        </div>
    </div>
@else
    <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-lg flex items-start gap-3">
        <i class="bi bi-hand-thumbs-up text-amber-600 text-xl mt-0.5"></i>
        <div>
            <p class="text-amber-800 font-medium">Select Your Vote</p>
            <p class="text-amber-700">Choose your favorite menu for tomorrow below. You can change your vote later if you change your mind.</p>
        </div>
    </div>
@endif

<!-- Menus Grid -->
@if($menus->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($menus as $menu)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow overflow-hidden border-2 {{ $userVote && $userVote->menu_id == $menu->id ? 'border-blue-500' : 'border-transparent hover:border-gray-200' }}">
                <!-- Image -->
                <div class="relative h-72 bg-linear-to-br from-gray-100 to-gray-200 overflow-hidden">
                    @if($menu->image_path)
                        <img 
                            src="{{ asset('storage/' . $menu->image_path) }}" 
                            class="w-full h-full object-cover" 
                            alt="{{ $menu->name }}"
                        >
                    @else
                        <div class="flex items-center justify-center h-full">
                            <i class="bi bi-image text-gray-400 text-5xl"></i>
                        </div>
                    @endif
                    <!-- Vote Badge -->
                    <div class="absolute top-3 right-3 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold flex items-center gap-1">
                        <i class="bi bi-hand-thumbs-up text-xs"></i>
                        {{ $menu->votes_count }}
                    </div>
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $menu->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $menu->description ?? 'Delicious menu option for tomorrow.' }}</p>

                    <!-- Vote Button -->
                    <form action="{{ route('user.vote') }}" method="POST">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                        <button type="submit" class="w-full py-2 px-4 rounded-lg font-semibold transition flex items-center justify-center gap-2 {{ $userVote && $userVote->menu_id == $menu->id ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}">
                            <i class="bi bi-hand-thumbs-up"></i>
                            <span>{{ $userVote && $userVote->menu_id == $menu->id ? 'Your Vote ✓' : 'Vote Now' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-8 text-center">
        <i class="bi bi-exclamation-triangle text-yellow-600 text-5xl mb-4"></i>
        <h3 class="text-xl font-bold text-yellow-900 mb-2">No Menus Available</h3>
        <p class="text-yellow-700">There are no menus available for tomorrow yet. Please check back later!</p>
    </div>
@endif
@endsection
