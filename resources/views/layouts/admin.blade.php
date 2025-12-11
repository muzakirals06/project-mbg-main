<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - MBG')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>

<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-linear-to-b from-gray-900 to-gray-800 text-gray-100 hidden md:flex md:flex-col shadow-xl">
            <!-- Header -->
            <div class="flex justify-center items-center h-16 border-b border-gray-700">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-check text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-black">Admin Panel</h2>
                        <p class="text-xs text-gray-400">MBG</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-black transition {{ request()->routeIs('admin.dashboard') ? 'hover:bg-blue-700 bg-blue-600 text-white ' : 'hover:bg-gray-700 hover:text-white' }}">
                    <i class="bi bi-speedometer2 text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.menus.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-black transition {{ request()->routeIs('admin.menus.*') ? 'hover:bg-blue-700 bg-blue-600 text-white ' : 'hover:bg-gray-700 hover:text-white' }}">
                    <i class="bi bi-menu-button-wide text-lg"></i>
                    <span class="font-medium">Menu Management</span>
                </a>
                <a href="{{ route('admin.admins.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-black transition {{ request()->routeIs('admin.admins.*') ? 'hover:bg-blue-700 bg-blue-600 text-white ' : 'hover:bg-gray-700 hover:text-white' }}">
                    <i class="bi bi-people text-lg"></i>
                    <span class="font-medium">Admin Management</span>
                </a>
                <a href="{{ route('admin.votes.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-black transition {{ request()->routeIs('admin.votes.*') ? 'hover:bg-blue-700 bg-blue-600 text-white ' : 'hover:bg-gray-700 hover:text-white' }}">
                    <i class="bi bi-bar-chart text-lg"></i>
                    <span class="font-medium">Votes Result</span>
                </a>
            </nav>

            <!-- User Info & Logout -->
            <div class="p-4 border-t border-gray-700">
                <div class="mb-4 p-3 bg-gray-700 rounded-xl">
                    <p class="text-xs text-gray-400 mb-1">Logged in as</p>
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-black hover:bg-red-600 hover:text-white transition font-medium">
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
                <h1 class="text-2xl font-bold text-gray-900">@yield('title', 'Admin Panel')</h1>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-600">Administrator</p>
                    </div>
                    <div
                        class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto">
                <div class="p-6 md:p-8">
                    <!-- Alerts -->
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg flex items-start gap-3">
                            <i class="bi bi-check-circle text-green-600 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-green-800 font-medium">Success</p>
                                <p class="text-green-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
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
