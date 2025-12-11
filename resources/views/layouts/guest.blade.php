<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MBG - Makan Bersama Gratis')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-blue-600 hover:text-blue-700 transition">
                    <i class="bi bi-heart-fill"></i>
                    <span>MBG</span>
                </a>
                <div class="text-gray-600 text-sm">
                    <span>Makan Bersama Gratis</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-[calc(100vh-240px)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="mb-2">&copy; {{ date('Y') }} MBG - Makan Bersama Gratis. Semua hak dilindungi.</p>
                <div class="flex items-center justify-center gap-2 text-blue-500 font-semibold">
                    <i class="bi bi-heart-fill"></i>
                    <span>Bersenang-senanglah bersama kami</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
