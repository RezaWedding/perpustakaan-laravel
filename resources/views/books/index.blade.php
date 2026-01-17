<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">📚 Manajemen Buku</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('books.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            ➕ Tambah Buku
        </a>

        @if (session('success'))
            <div class="mt-4 text-green-600">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full mt-4 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Penulis</th>
                    <th class="border p-2">Penerbit</th>
                    <th class="border p-2">Tahun</th>
                    <th class="border p-2">Stok</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="border p-2">{{ $book->judul }}</td>
                        <td class="border p-2">{{ $book->penulis }}</td>
                        <td class="border p-2">{{ $book->penerbit }}</td>
                        <td class="border p-2">{{ $book->tahun_terbit }}</td>
                        <td class="border p-2">{{ $book->stok }}</td>
                        <td class="border p-2 flex gap-2">
                            <a href="{{ route('books.edit', $book->id) }}"
                               class="text-blue-600">Edit</a>

                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600"
                                        onclick="return confirm('Hapus buku?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-4">
                            Data buku kosong
                        </td>
                    </tr>
                @endforelse
                <a href="{{ route('books.export.excel') }}"
   class="bg-green-600 text-white px-4 py-2 rounded ml-2">
    📥 Export Excel
</a>
            </tbody>
        </table>
    </div>
</x-app-layout>
