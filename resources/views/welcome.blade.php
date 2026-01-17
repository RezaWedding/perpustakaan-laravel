<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">📚 Perpustakaan</h1>
            <div class="space-x-6">
                <a href="#home" class="hover:text-indigo-600">Home</a>
                <a href="#about" class="hover:text-indigo-600">Tentang</a>
                <a href="#features" class="hover:text-indigo-600">Fitur</a>

                @auth
                    <a href="/dashboard" class="font-semibold text-indigo-600">Dashboard</a>
                @else
                    <a href="/login" class="font-semibold">Login</a>
                    <a href="/register" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="pt-32 pb-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Selamat Datang di Perpustakaan Digital
            </h2>
            <p class="text-lg mb-8">
                Kelola peminjaman buku dengan mudah, cepat, dan modern
            </p>

            @guest
                <a href="/register"
                   class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-200">
                    Mulai Sekarang
                </a>
            @endguest
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-3xl font-bold mb-4">Tentang Perpustakaan</h3>
            <p class="text-gray-600 max-w-3xl mx-auto">
                Website perpustakaan digital ini dibuat untuk memudahkan pengelolaan data buku,
                anggota, serta proses peminjaman dan pengembalian buku secara online.
            </p>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-20 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12">Fitur Unggulan</h3>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="font-bold text-xl mb-2">Manajemen Buku</h4>
                    <p class="text-gray-600">
                        Tambah, edit, dan hapus data buku dengan mudah.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="font-bold text-xl mb-2">Peminjaman Online</h4>
                    <p class="text-gray-600">
                        Proses peminjaman dan pengembalian buku lebih cepat.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="font-bold text-xl mb-2">Data Anggota</h4>
                    <p class="text-gray-600">
                        Kelola data anggota perpustakaan dengan aman.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-indigo-600 text-white py-6 text-center">
        <p>© {{ date('Y') }} Perpustakaan Digital | Laravel 12</p>
    </footer>

</body>
</html>
