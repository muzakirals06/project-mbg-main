<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - MBG')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="h-full w-64 bg-white border-r border-gray-200 shadow-lg hidden md:flex md:flex-col">
            <!-- Header -->
            <div class="flex h-16 justify-center items-center border-b border-gray-200">
                <div class="flex items-center gap-2 mb-2">
                    <i class="bi bi-heart-fill text-blue-600 text-2xl"></i>
                    <h2 class="text-xl font-bold text-gray-900">MBG User</h2>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('user.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="bi bi-house-door text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 transition {{ request()->routeIs('user.history') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    <i class="bi bi-clock-history text-lg"></i>
                    <span class="font-medium">My Votes History</span>
                </a>
            </nav>

            <!-- User Info & Logout -->
            <div class="p-4 border-t border-gray-200">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition font-medium">
                        <i class="bi bi-box-arrow-right text-lg"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <div class="bg-white shadow-md h-16 px-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-600">User</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6 md:p-8">
                    <!-- Alerts -->
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg flex items-start gap-3">
                            <i class="bi bi-check-circle text-green-600 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-green-800 font-medium">Success</p>
                                <p class="text-green-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg flex items-start gap-3">
                            <i class="bi bi-exclamation-circle text-red-600 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-red-800 font-medium">Error</p>
                                <p class="text-red-700 text-sm">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Page Content -->
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
