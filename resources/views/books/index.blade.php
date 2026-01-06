<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-cover bg-center min-h-screen"
      style="background-color: white;">
      
<!-- NAVBAR -->
<nav class="bg-blue-900/90 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex space-x-6 text-lg font-medium">
            <a href="/admin/dashboard" class="hover:text-gray-300">Dashboard</a>
            <a href="/books" class="hover:text-gray-300">Kelola Buku</a>
            <a href="/borrowings" class="hover:text-gray-300">Data Peminjaman</a>
            <a href="/logout" class="hover:text-gray-300">Logout</a>
        </div>

        <div class="flex items-center">
            <div class="bg-white text-blue-900 font-bold rounded-full w-10 h-10 flex items-center justify-center shadow-lg">
                P
            </div>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto mt-10 px-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-blue-900">Daftar Buku</h1>

        <a href="/admin/books/create"
           class="bg-blue-900 text-white px-6 py-3 rounded-lg hover:bg-blue-800 transition shadow-md">
            + Tambah Buku
        </a>
    </div>

    <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-6 border-t-4 border-blue-900 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-blue-900 text-white">
                    <th class="py-3 px-4">Cover</th>
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Judul</th>
                    <th class="py-3 px-4">Pengarang</th>
                    <th class="py-3 px-4">Penerbit</th>
                    <th class="py-3 px-4">Tahun</th>
                    <th class="py-3 px-4">Stok</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
            @foreach ($books as $book)

                @php
                    // fallback status untuk data lama
                    $status = $book->status ?? ($book->stok > 0 ? 'tersedia' : 'habis');
                @endphp

                <tr class="border-b hover:bg-gray-100 transition">
                    <td class="py-3 px-4">
                        @if($book->cover)
                            <img src="{{ asset('covers/'.$book->cover) }}"
                                 class="w-16 h-20 object-cover rounded shadow">
                        @else
                            <span class="text-gray-400 italic">Tidak ada</span>
                        @endif
                    </td>

                    <td class="py-3 px-4">{{ $book->id }}</td>
                    <td class="py-3 px-4 font-medium">{{ $book->judul }}</td>
                    <td class="py-3 px-4">{{ $book->pengarang }}</td>
                    <td class="py-3 px-4">{{ $book->penerbit }}</td>
                    <td class="py-3 px-4">{{ $book->tahun_terbit }}</td>

                    <td class="py-3 px-4">
                        <span class="{{ $book->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $book->stok }}
                        </span>
                    </td>

                    <!-- STATUS (STEP 5) -->
                    <td class="py-3 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($status === 'tersedia')
                                bg-green-100 text-green-700
                            @elseif($status === 'dipinjam')
                                bg-yellow-100 text-yellow-700
                            @else
                                bg-red-100 text-red-700
                            @endif
                        ">
                            {{ ucfirst($status) }}
                        </span>
                    </td>

                    <td class="py-3 px-4 whitespace-nowrap space-x-2">
                        <a href="/admin/books/{{ $book->id }}/edit"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="/admin/books/{{ $book->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin ingin menghapus?')"
                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<footer class="bg-blue-900 text-white mt-16 py-6">
    <div class="text-center">
        <p class="text-sm">&copy; {{ date('Y') }} Perpusku Admin Panel</p>
    </div>
</footer>

</body>
</html>
