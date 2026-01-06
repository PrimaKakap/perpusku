<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<!--untuk hide pesan eror-->
<script>
    const input = document.getElementById('duration_days');
    const errorText = document.getElementById('error-duration');

    input.addEventListener('input', function () {
        if (this.value > 14) {
            errorText.classList.remove('hidden');
            this.classList.add('border-red-500');
        } else {
            errorText.classList.add('hidden');
            this.classList.remove('border-red-500');
        }
    });
</script>

<body class="bg-cover bg-center min-h-screen"
      style="background-color: white;">
      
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

    <!-- FORM CONTENT -->
    <div class="max-w-xl mx-auto mt-14 px-6">

        <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-8 border-t-4 border-blue-900">

            <h2 class="text-3xl font-bold text-blue-900 mb-6 text-center">
                Form Peminjaman Buku
            </h2>

            <form method="POST" action="/borrow" class="space-y-6">
                @csrf

                <input type="hidden" name="book_id" value="{{ $book_id }}">

                <!-- Lama Pinjam -->
<div>
    <label class="block text-lg font-medium mb-2">
        Lama Pinjam (hari)</span>
    </label>

    <input type="number"
           id="duration_days"
           name="duration_days"
           required
           min="1"
           max="14"
           class="w-full px-4 py-3 rounded-lg border border-gray-300
                  focus:ring-2 focus:ring-blue-900 focus:outline-none">

    <!-- ERROR MESSAGE -->
    <p id="error-duration" class="text-red-600 text-sm mt-2 hidden">
        Lama peminjaman maksimal 14 hari (2 minggu). Silakan input ulang.
    </p>
</div>
<p>lama peminjaman tidak boleh lebih dari 14 hari</p>

                <!-- Button -->
                <div class="flex flex-col md:flex-row gap-4">
                    <button type="submit"  
                            class="bg-blue-900 text-white px-6 py-3 rounded-lg font-semibold
                                   hover:bg-blue-800 transition shadow-md w-full md:w-auto" >
                        Ajukan Peminjaman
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
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <p>&nbsp</p>
    <!-- FOOTER -->
    <footer class="bg-blue-900 text-white mt-16 py-6">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Perpusku. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
