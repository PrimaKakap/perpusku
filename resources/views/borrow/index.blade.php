<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-cover bg-center min-h-screen"
      style="background-image: url('https://unsplash.com/photos/a-blue-background-with-lines-and-dots-xuTJZ7uD7');">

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

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-blue-900">
                Data Peminjaman Buku
            </h2>

            <a href="/admin/dashboard"
               class="border border-blue-900 text-blue-900 px-5 py-2 rounded-lg
                      hover:bg-blue-900 hover:text-white transition">
                Kembali
            </a>
        </div>

        <!-- TABLE CARD -->
        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-6 border-t-4 border-blue-900 overflow-x-auto">

            <table class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-blue-900 text-white">
                        <th class="py-3 px-4 text-left">NIM</th>
                        <th class="py-3 px-4 text-left">Nama Mahasiswa</th>
                        <th class="py-3 px-4 text-left">Buku</th>
                        <th class="py-3 px-4 text-left">Tanggal Pinjam</th>
                        <th class="py-3 px-4 text-left">Tanggal Kembali</th>
                        <th class="py-3 px-4 text-left">Status</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @foreach($borrowings as $b)
                    <tr class="border-b hover:bg-gray-100 transition">

                        <td class="py-3 px-4">{{ $b->user->nim }}</td>
                        <td class="py-3 px-4 font-medium">{{ $b->user->name }}</td>
                        <td class="py-3 px-4">{{ $b->book->judul }}</td>
                        <td class="py-3 px-4">{{ $b->tanggal_pinjam }}</td>
                        <td class="py-3 px-4">{{ $b->tanggal_kembali }}</td>

                        <td class="py-3 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $b->status === 'dipinjam'
                                   ? 'bg-yellow-100 text-yellow-700'
                                   : 'bg-green-100 text-green-700' }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>

                        <td class="py-3 px-4">
                            @if($b->status === 'dipinjam')
                            <form action="/borrowings/{{ $b->id }}/return" method="POST"
                                  onsubmit="return confirm('Yakin buku sudah dikembalikan?')">
                                @csrf
                               @if($b->status === 'dipinjam')
<form action="/borrowings/{{ $b->id }}/return" method="POST"
      onsubmit="return confirm('Yakin buku sudah dikembalikan?')">
    @csrf
    @method('PATCH')

    <button
class="bg-green-600 text-white px-4 py-2 rounded-lg
               hover:bg-green-700 transition shadow">
        Dikembalikan
    </button>
</form>
@else
    <span class="text-gray-400 italic">Selesai</span>
@endif

                            </form>
                            @else
                                <span class="text-gray-400 italic">Selesai</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>

</body>
</html>
