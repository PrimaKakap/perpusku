<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-blue-900 text-white shadow-md">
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
    <div class="max-w-7xl mx-auto mt-10 px-6">
        <h2 class="text-3xl font-bold text-blue-900">Dashboard Admin</h2>
        <p class="mt-2 text-lg">Halo, <span class="font-semibold">{{ auth()->user()->name }}</span></p>

        <!-- Contoh card statistik admin -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">

                <div class="bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-900">
                    <h3 class="text-xl font-semibold text-blue-900">Jumlah Buku</h3>
                    <p class="mt-3 text-3xl font-bold text-gray-700">{{ $jumlah_buku }}</p>
                </div>

                <div class="bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-900">
                    <h3 class="text-xl font-semibold text-blue-900">Peminjaman Aktif</h3>
                    <p class="mt-3 text-3xl font-bold text-gray-700">{{ $peminjaman_aktif }}</p>
                </div>

                <div class="bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-900">
                    <h3 class="text-xl font-semibold text-blue-900">Anggota Terdaftar</h3>
                    <p class="mt-3 text-3xl font-bold text-gray-700">{{ $jumlah_anggota }}</p>
                </div>

            </div>
<!-- HERO SECTION -->
<div class="mt-16 bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="grid grid-cols-1 md:grid-cols-2">

        <!-- LEFT CONTENT -->
        <div class="p-10 flex flex-col justify-center">
            <h3 class="text-3xl font-bold text-blue-900 mb-4">
                Kelola Perpustakaan Lebih Mudah
            </h3>

            <p class="text-gray-600 text-lg mb-6">
                Dashboard admin ini membantu Anda mengelola buku,
                peminjaman, dan anggota perpustakaan secara efisien
                dan terstruktur.
            </p>
            <div class="mt-6">
                <a href="/books"
                   class="inline-block bg-blue-900 text-white px-6 py-3 rounded-lg
                          hover:bg-blue-800 transition shadow-md">
                    Kelola Buku Sekarang
                </a>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="relative h-72 md:h-auto">
            <img src="{{ asset('images/fantastic_library.png') }}"
                 alt="Perpustakaan"
                 class="absolute inset-0 w-full h-full object-cover">
        </div>

    </div>
</div>
<div class="p-10 flex flex-col justify-center">
<h3 class="text-3xl font-bold text-blue-900 mb-4">Kenapa Harus di Perpusku?</h3>
  <ul class="space-y-3 text-gray-700">
                <li>&nbsp&nbsp&nbsp&nbspManajemen data buku jadi lebih mudah dengan sistem yang simpel. Website Perpusku dirancang untuk menangani prosedur peminjaman, secara real time berbasis local Cient-server Architecture. Sehingga data data yang disimpan akan terjamin keamanannya di database karena berbasis local dan tidak bisa diakses public. Fungsi lainnya diantara memoitoring detail peminjaman mahasiswa dengan presisi. Perpusku website perpustakaan cepat, simple, aman, dan terpercaya.</li>
            </ul>
</div>


    </div>




    <!-- FOOTER -->
    <footer class="bg-blue-900 text-white mt-14 py-6">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Perpustakaan Digital. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>

