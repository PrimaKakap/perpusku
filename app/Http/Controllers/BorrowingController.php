<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    
    // ADMIN: LIST PEMINJAMAN
    
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'book'])->get();
        return view('borrow.index', compact('borrowings'));
        
    }


    // MAHASISWA: FORM PINJAM

    public function create($book_id)
    {
        return view('borrow.create', compact('book_id'));
    }


    // MAHASISWA: SIMPAN PEMINJAMAN
  
public function store(Request $request)
{
    $request->validate([
        'book_id' => 'required|exists:books,id',
        'duration_days' => 'required|integer|min:1|max:14'
    ], [
        'duration_days.max' => 'Lama peminjaman maksimal 14 hari (2 minggu).'
    ]);
        $book = Book::findOrFail($request->book_id);

        // Cek stok
        if ($book->stok < 1) {
            return back()->with('error', 'Stok buku habis');
        }

        // Simpan peminjaman
        Borrowing::create([
            'user_id' => Auth::id(),
            'nim' => Auth::user()->nim,
            'book_id' => $book->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays((int) $request->duration_days),
            'status' => 'dipinjam',
        ]);

        // Kurangi stok buku
        $book->decrement('stok');

        return redirect('/booksm/indexm')
            ->with('success', 'Buku berhasil dipinjam');
    }

        //ADMIN: HAPUS DATA PEMINJAM YG UDH NGEMBALIKAN BUKU
public function returnBook($id)
{
    $borrowing = Borrowing::with('book')->findOrFail($id);

    // Cegah double return
    if ($borrowing->status === 'dikembalikan') {
        return back()->with('info', 'Buku sudah dikembalikan');
    }

    // Update status
    $borrowing->update([
        'status' => 'dikembalikan'
    ]);

    // Tambah stok buku
    $borrowing->book->increment('stok');

    return back()->with('success', 'Buku berhasil dikembalikan');
}

}