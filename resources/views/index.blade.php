<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MBG - Makan Bersama Gratis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-linear-to-br from-blue-50 via-white to-cyan-50 min-h-screen">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-md shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2 text-2xl font-bold text-blue-600">
                    <i class="bi bi-heart-fill"></i>
                    <span>MBG</span>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('login') }}" class="px-6 py-2 text-gray-700 hover:text-blue-600 font-medium transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                        Register
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Main Logo/Icon -->
            <div class="mb-8 animate-bounce">
                <div class="inline-block text-7xl text-blue-600">
                    <i class="bi bi-heart-fill"></i>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-4">
                Makan Bersama Gratis
            </h1>

            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-gray-600 mb-8">
                Bersama-sama memilih menu makanan favorit setiap hari
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold text-lg shadow-lg hover:shadow-xl">
                    <i class="bi bi-box-arrow-in-right text-xl"></i>
                    Login Sekarang
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-blue-600 border-2 border-blue-600 rounded-xl hover:bg-blue-50 transition font-semibold text-lg">
                    <i class="bi bi-person-plus text-xl"></i>
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-4 bg-white/40 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-16">
                Mengapa Bergabung?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-calendar-check text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Voting Harian</h3>
                    <p class="text-gray-700">Setiap hari Anda bisa memilih menu makanan favorit untuk hari berikutnya dengan mudah dan cepat.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-8 hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-trophy text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pilihan Populer</h3>
                    <p class="text-gray-700">Menu yang paling banyak dipilih akan menjadi menu utama untuk hari tersebut. Suara Anda berpengaruh!</p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-emoji-smile text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Makan Gratis</h3>
                    <p class="text-gray-700">Nikmati makanan gratis bersama teman-teman dengan pilihan menu yang telah disepakati bersama.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 px-4 bg-gradient-to-r from-blue-600 to-cyan-600 text-white">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <p class="text-5xl font-bold mb-2">1000+</p>
                <p class="text-lg opacity-90">Pengguna Aktif</p>
            </div>
            <div>
                <p class="text-5xl font-bold mb-2">500+</p>
                <p class="text-lg opacity-90">Menu Tersedia</p>
            </div>
            <div>
                <p class="text-5xl font-bold mb-2">10K+</p>
                <p class="text-lg opacity-90">Voting Setiap Hari</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4">
        <div class="max-w-4xl mx-auto bg-gradient-to-r from-blue-500 to-cyan-500 rounded-3xl p-12 text-white text-center shadow-2xl">
            <h2 class="text-4xl font-bold mb-6">Siap Mulai Voting?</h2>
            <p class="text-lg mb-8 opacity-90">Bergabunglah dengan ribuan pengguna lainnya dan mulai pilih menu makanan favorit Anda sekarang juga!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-blue-600 rounded-xl hover:bg-gray-100 transition font-semibold text-lg">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-8 py-4 border-2 border-white text-white rounded-xl hover:bg-white/20 transition font-semibold text-lg">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-blue-500 font-bold text-lg mb-4">
                        <i class="bi bi-heart-fill"></i> MBG
                    </div>
                    <p class="text-sm">Platform voting menu makanan gratis untuk komunitas</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Menu</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: info@mbg.local</li>
                        <li>Telp: +62-XXX-XXXX-XXXX</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 text-center text-sm">
                <p>&copy; {{ date('Y') }} MBG - Makan Bersama Gratis. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>
