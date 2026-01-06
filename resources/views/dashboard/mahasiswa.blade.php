<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-cover bg-center min-h-screen"
      style="background-image: url('https://images.unsplash.com/photo-1529148482759-b35b25c5f217?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');">

    <!-- NAVBAR -->
    <nav class="bg-blue-900/90 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Menu kiri -->
            <div class="flex space-x-6 text-lg font-medium">
                <a href="/mahasiswa/dashboard" class="hover:text-gray-300">Home</a>
                <a href="/booksm/indexm" class="hover:text-gray-300">Daftar Buku</a>
                <a href="/logout" class="hover:text-gray-300">Logout</a>
            </div>

            <!-- Logo kanan -->
            <div class="flex items-center space-x-2">
                <div class="bg-white text-blue-900 font-bold rounded-full w-10 h-10 flex items-center justify-center shadow-lg">
                    P
                </div>
                <span class="text-xl font-semibold">Perpusku</span>
            </div>

        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="max-w-6xl mx-auto mt-10 px-6">

        <!-- WELCOME CARD -->
        <div class="bg-white/90 shadow-lg rounded-xl p-6 backdrop-blur-md border-t-4 border-blue-900">
            <h2 class="text-3xl font-bold text-blue-900">Dashboard Mahasiswa</h2>

            <p class="mt-3 text-lg">
                Selamat datang,
                <strong class="text-blue-900">{{ auth()->user()->name }}</strong>
            </p>

            <p class="mt-2">Kami sangat senang atas kunjungan anda ke perpustakaan</p>
        </div>

        <!-- ABOUT US SECTION -->
        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card 1 -->
            <div class="bg-white/90 p-6 rounded-xl shadow-md border-t-4 border-blue-900 backdrop-blur">
                <h3 class="text-2xl font-semibold text-blue-900 mb-3">Tentang Perpusku</h3>
                <p class="text-gray-700">
                   &nbsp&nbspPerpusku adalah website peminjaman buku yang membantu mahasiswa meningkatkan minat baca. Kami mau memberikan kemudahan dalam meminjam buku dengan proses sesimpel mungkin. 
                   Anda bisa melihat daftar buku dan memulai meminjam buku pilihan anda. Selamat membaca! 
            </p>
    <p>&nbsp</p>
    <p>&nbsp</p>
            <a href="/booksm/indexm"
                   class="inline-block bg-blue-900 text-white px-6 py-3 rounded-lg
                          hover:bg-blue-800 transition shadow-md">
                    Lihat Daftar Buku
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white/90 p-6 rounded-xl shadow-md border-t-4 border-blue-900 backdrop-blur">
                 <img src="{{ asset('images/read.png') }}"
                 alt="Perpustakaan"
                     class="rounded-lg w-full object-cover h-64 md:h-96">
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="bg-blue-900 text-white mt-14 py-6">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Perpusku - Dashboard Mahasiswa. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
