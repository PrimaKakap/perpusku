<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

// Login
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

//register
// REGISTER
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);


// Mahasiswa Dashboard
Route::get('/mahasiswa/dashboard', function () {
    return view('dashboard.mahasiswa');
})->middleware('auth');

// Admin Dashboard
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;

Route::get('/admin/dashboard', function () {
    return view('dashboard.admin', [
        'jumlah_buku' => Book::count(),
        'peminjaman_aktif' => Borrowing::where('status', 'dipinjam')->count(),
        'jumlah_anggota' => User::where('role', 'mahasiswa')->count(),
    ]);
});



// Buku
Route::get('/books', [BookController::class, 'index'])->middleware('auth');
Route::get('/books/create', [BookController::class, 'create'])->middleware('auth');
Route::post('/books', [BookController::class, 'store'])->middleware('auth');
Route::post('/books/{id}/set-status', [BookController::class, 'setStatus'])->middleware('auth');

// Peminjaman
Route::get('/borrow/{book_id}', [BorrowingController::class, 'create'])->middleware('auth');
Route::post('/borrow', [BorrowingController::class, 'store'])->middleware('auth');
Route::get('/borrowings', [BorrowingController::class, 'index'])->middleware('auth');

use App\Http\Controllers\RegisterController;

Route::get('/register', [RegisterController::class, 'registerPage']);
Route::post('/register', [RegisterController::class, 'register']);

//middleware admin
Route::middleware(['role:admin'])->group(function () {
    Route::get('/dashboard/admin', function () {
        return view('admin.dashboard');
    });
});

//middleware mahasiswa
Route::middleware(['role:mahasiswa'])->group(function () {
    Route::get('/dashboard/mahasiswa', function () {
        return view('mahasiswa.dashboard');
    });
});

//CRUD
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/books', [BookController::class, 'index']);
    Route::get('/admin/books/create', [BookController::class, 'create']);
    Route::post('/admin/books', [BookController::class, 'store']);
    Route::get('/admin/books/{id}/edit', [BookController::class, 'edit']);
    Route::put('/admin/books/{id}', [BookController::class, 'update']);
    Route::delete('/admin/books/{id}', [BookController::class, 'destroy']);
});


Route::get('/booksm/indexm', function () {
    $books = Book::all();   // ambil semua buku
    return view('booksm.indexm', compact('books'));
});

//HAPUS DATA PEMINJAM
Route::patch('/borrowings/{id}/return', 
    [BorrowingController::class, 'returnBook']
)->middleware('auth');


//  SEARCH INDEXM
Route::get('/booksm/indexm', [BookController::class, 'indexm']);

