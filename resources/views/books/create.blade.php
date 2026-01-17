<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">➕ Tambah Buku</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <input name="judul" placeholder="Judul" class="border p-2 w-full mb-2">
            <input name="penulis" placeholder="Penulis" class="border p-2 w-full mb-2">
            <input name="penerbit" placeholder="Penerbit" class="border p-2 w-full mb-2">
            <input name="tahun_terbit" placeholder="Tahun Terbit" class="border p-2 w-full mb-2">
            <input name="stok" placeholder="Stok" class="border p-2 w-full mb-2">

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>
