<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">✏️ Edit Buku</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input name="judul" value="{{ $book->judul }}" class="border p-2 w-full mb-2">
            <input name="penulis" value="{{ $book->penulis }}" class="border p-2 w-full mb-2">
            <input name="penerbit" value="{{ $book->penerbit }}" class="border p-2 w-full mb-2">
            <input name="tahun_terbit" value="{{ $book->tahun_terbit }}" class="border p-2 w-full mb-2">
            <input name="stok" value="{{ $book->stok }}" class="border p-2 w-full mb-2">

            <button class="bg-green-600 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
