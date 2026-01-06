<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-blue-900 text-white shadow-md">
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
    <div class="max-w-4xl mx-auto mt-12 px-6">

        <div class="bg-white rounded-xl shadow-lg p-8 border-t-4 border-blue-900">

            <h1 class="text-3xl font-bold text-blue-900 mb-8 text-center">
                Tambah Buku
            </h1>

            <form action="/admin/books" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-medium mb-2">Kode Buku</label>
                        <input type="text" name="kode_buku" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Buku</label>
                        <input type="text" name="judul" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Pengarang</label>
                        <input type="text" name="pengarang" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Penerbit</label>
                        <input type="text" name="penerbit" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Kategori</label>
                        <input type="text" name="kategori" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Stok</label>
                        <input type="number" name="stok" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300
                                      focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Cover Buku</label>
                        <input type="file" name="cover"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2
                                      file:bg-blue-900 file:text-white
                                      file:px-4 file:py-2 file:rounded-lg
                                      file:border-0 file:cursor-pointer
                                      hover:file:bg-blue-800 transition">
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex flex-col md:flex-row gap-4 pt-6">
                    <button type="submit"
                            class="bg-blue-900 text-white px-6 py-3 rounded-lg font-semibold
                                   hover:bg-blue-800 transition shadow-md w-full md:w-auto">
                        Simpan Buku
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
