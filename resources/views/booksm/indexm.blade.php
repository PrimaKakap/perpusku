<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-blue-900/90 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex space-x-6 text-lg font-medium">
            <a href="/mahasiswa/dashboard" class="hover:text-gray-300">Home</a>
            <a href="/booksm/indexm" class="hover:text-gray-300">Daftar Buku</a>
            <a href="/logout" class="hover:text-gray-300">Logout</a>
        </div>

        <div class="flex items-center space-x-2">
            <div class="bg-white text-blue-900 font-bold rounded-full w-10 h-10 flex items-center justify-center shadow-lg">
                P
            </div>
            <span class="text-xl font-semibold">Perpusku</span>
        </div>
    </div>
</nav>

<!-- HERO / BACKGROUND SECTION -->
<section
    class="bg-cover bg-center"
    style="background-image: url('/images/bg.png');"
>
    <!-- Overlay -->
    <div class="bg-blue-900/70">
        <div class="max-w-7xl mx-auto px-6 py-16 text-white">

            <h2 class="text-4xl font-bold mb-4">
                Daftar Buku Perpustakaan
            </h2>

            <!-- SEARCH -->
            <form method="GET" action="/booksm/indexm" class="mt-6">
                <div class="flex gap-2 max-w-md">
                    <input
    type="text"
    name="search"
    value="{{ request('search') }}"
    placeholder="Cari judul buku..."
    class="flex-1 px-4 py-2 rounded-lg
           text-gray-800 bg-white
           border-2 border-blue-900
           focus:border-blue-900
           focus:ring-2 focus:ring-blue-300
           focus:outline-none
           transition"
                    >
                    <button
                        type="submit"
                        class="bg-white text-blue-900 px-5 rounded-lg font-semibold hover:bg-gray-200">
                        Cari
                    </button>
                </div>
            </form>

        </div>
    </div>
</section>

    <p>&nbsp</p>
    <p>&nbsp</p>
   

<!-- CONTENT -->
<div class="max-w-7xl mx-auto -mt-20 px-6 relative z-10">

    <!-- GRID BUKU -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @foreach ($books as $book)
        <div class="bg-white rounded-xl shadow-md p-4 border-t-4 border-blue-900
                    hover:shadow-xl transition flex flex-col h-full">

            <!-- COVER -->
            <div class="h-48 mb-4">
                @if ($book->cover)
                    <img src="/covers/{{ $book->cover }}"
                         alt="{{ $book->judul }}"
                         class="w-full h-full object-cover rounded-lg">
                @else
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center rounded-lg text-gray-500">
                        Tidak ada cover
                    </div>
                @endif
            </div>

            <!-- INFO -->
            <div class="flex-grow">
                <h3 class="text-lg font-semibold text-blue-900 mb-1 line-clamp-2">
                    {{ $book->judul }}
                </h3>

                <p class="text-sm text-gray-600">Kode: {{ $book->kode_buku }}</p>
                <p class="text-sm text-gray-600">Pengarang: {{ $book->pengarang }}</p>
                <p class="text-sm text-gray-600">Tahun: {{ $book->tahun_terbit }}</p>

                <p class="mt-2 text-sm font-semibold">
                    Stok:
                    <span class="{{ $book->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $book->stok }}
                    </span>
                </p>
            </div>

            <!-- ACTION -->
            <div class="mt-auto pt-4">
                @if ($book->stok > 0)
                    <a href="/borrow/{{ $book->id }}"
                       class="block w-full bg-blue-900 text-white py-2 rounded-lg text-center hover:bg-blue-800 transition">
                        Pinjam Buku
                    </a>
                @else
                    <button disabled
                            class="w-full bg-gray-400 text-white py-2 rounded-lg cursor-not-allowed">
                        Stok Habis
                    </button>
                @endif
            </div>

        </div>
        @endforeach

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-blue-900 text-white mt-24 py-6">
    <div class="max-w-7xl mx-auto text-center">
        <p class="text-sm">&copy; {{ date('Y') }} Perpusku. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
