<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-cover bg-center min-h-screen"
      style="background-color: white;">

    <!-- NAVBAR -->
    <nav class="bg-blue-900/90 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Left Menu -->
            <div class="flex space-x-6 text-lg font-medium">
                <a href="/admin/dashboard" class="hover:text-gray-300">Dashboard</a>
                <a href="/books" class="hover:text-gray-300">Kelola Buku</a>
                <a href="/borrowings" class="hover:text-gray-300">Data Peminjaman</a>
                <a href="/logout" class="hover:text-gray-300">Logout</a>
            </div>

            <!-- Logo -->
            <div class="flex items-center">
                <div class="bg-white text-blue-900 font-bold rounded-full w-10 h-10 flex items-center justify-center shadow-lg">
                    P
                </div>
            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="max-w-3xl mx-auto mt-12 px-6">

        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-8 border-t-4 border-blue-900">

            <h1 class="text-3xl font-bold text-blue-900 mb-8 text-center">
                Edit Buku
            </h1>

            <form action="/admin/books/{{ $book->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- kode buku -->
                 <div>
                <label class="block text-lg font-medium mb-2">kode buku</label>
                <input type="text" name="kode_buku" value="{{ $book->kode_buku }}"
                 class="w-full px-4 py-3 rounded-lg border border-gray-300
                                  focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <!-- kategori -->
                 <div>
                <label class="block text-lg font-medium mb-2">kategori</label>
                <input type="text" name="kategori" value="{{ $book->kategori }}"
                class="w-full px-4 py-3 rounded-lg border border-gray-300
                                  focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <!-- Judul -->
                <div>
                    <label class="block text-lg font-medium mb-2">Judul Buku</label>
                    <input type="text" name="judul" value="{{ $book->judul }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300
                                  focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <!-- Penulis -->
                <div>
                    <label class="block text-lg font-medium mb-2">Penulis</label>
                    <input type="text" name="pengarang" value="{{ $book->pengarang }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300
                                  focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <!-- Penerbit -->
                <div>
                    <label class="block text-lg font-medium mb-2">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ $book->penerbit }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300
                                  focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <!-- Tahun & Stok -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-lg font-medium mb-2">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-lg font-medium mb-2">Stok</label>
                        <input type="number" name="stok" value="{{ $book->stok }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <!-- Status Buku -->
<div>
    <label class="block text-lg font-medium mb-2">Status Buku</label>
    <select name="status"
            class="w-full px-4 py-3 rounded-lg border border-gray-300
                   focus:ring-2 focus:ring-blue-900 focus:outline-none">
        <option value="tersedia" {{ $book->status == 'tersedia' ? 'selected' : '' }}>
            Tersedia
        </option>
        <option value="dipinjam" {{ $book->status == 'dipinjam' ? 'selected' : '' }}>
            Dipinjam
        </option>
    </select>
</div>
<!-- Cover Buku -->
<div>
    <label class="block text-lg font-medium mb-3">Cover Buku</label>

    <!-- Preview Cover Lama -->
    @if ($book->cover)
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-2">Cover Saat Ini:</p>
            <img src="{{ asset('covers/' . $book->cover) }}"
                 class="w-32 h-44 object-cover rounded-lg shadow-md border">
        </div>
    @else
        <p class="text-sm text-gray-500 mb-4">Belum ada cover</p>
    @endif

    <!-- Upload Cover Baru -->
    <input type="file" name="cover"
           class="w-full border border-gray-300 rounded-lg px-3 py-2
                  file:bg-blue-900 file:text-white
                  file:px-4 file:py-2 file:rounded-lg
                  file:border-0 file:cursor-pointer
                  hover:file:bg-blue-800 transition">
    
    <p class="text-sm text-gray-500 mt-2">
        Kosongkan jika tidak ingin mengganti cover
    </p>
</div>


                <!-- Buttons -->
                <div class="flex flex-col md:flex-row gap-4 pt-4">
                    <button type="submit"
                            class="bg-blue-900 text-white px-6 py-3 rounded-lg font-semibold
                                   hover:bg-blue-800 transition shadow-md w-full md:w-auto">
                        Update Buku
                    </button>

                    <a href="/books"
                       class="text-center border border-blue-900 text-blue-900 px-6 py-3 rounded-lg
                              hover:bg-blue-900 hover:text-white transition w-full md:w-auto">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="bg-blue-900 text-white mt-16 py-6">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Perpusku Admin Panel. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
