<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Perpustakaan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome -->
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-xl font-bold mb-2">
                    Selamat datang, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-gray-600">
                    Kelola data perpustakaan dengan mudah melalui dashboard ini.
                </p>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-indigo-600 text-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold">Total Buku</h4>
                    <p class="text-3xl font-bold mt-2">120</p>
                </div>

                <div class="bg-green-600 text-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold">Anggota</h4>
                    <p class="text-3xl font-bold mt-2">45</p>
                </div>

                <div class="bg-orange-500 text-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold">Dipinjam</h4>
                    <p class="text-3xl font-bold mt-2">18</p>
                </div>

            </div>

            <!-- Menu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('books.index') }}"
                   class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h4 class="font-bold text-lg mb-2">📚 Data Buku</h4>
                    <p class="text-gray-600">
                        Kelola data buku perpustakaan
                    </p>
                </a>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="font-bold text-lg mb-2">👥 Data Anggota</h4>
                    <p class="text-gray-600">
                        Kelola data anggota perpustakaan
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="font-bold text-lg mb-2">🔄 Peminjaman</h4>
                    <p class="text-gray-600">
                        Kelola peminjaman dan pengembalian buku
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
