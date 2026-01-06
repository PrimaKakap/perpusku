<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // LIST BUKU (ADMIN)

    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }


    // FORM CREATE
  
    public function create()
    {
        return view('books.create');
    }


    // STORE BUKU + UPLOAD COVER
   
    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'     => 'required|unique:books,kode_buku',
            'judul'         => 'required',
            'pengarang'     => 'required',
            'penerbit'      => 'required',
            'tahun_terbit'  => 'required|integer',
            'kategori'      => 'required',
            'stok'          => 'required|integer|min:0',
            'cover'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'kode_buku',
            'judul',
            'pengarang',
            'penerbit',
            'tahun_terbit',
            'kategori',
            'stok',
        ]);

        // status default
        $data['status'] = 'tersedia';

        // upload cover
        if ($request->hasFile('cover')) {
            $fileName = time().'_'.$request->file('cover')->getClientOriginalName();
            $request->file('cover')->move(public_path('covers'), $fileName);
            $data['cover'] = $fileName;
        }

        Book::create($data);

        return redirect('/books')->with('success', 'Buku berhasil ditambahkan');
    }


    // FORM EDIT
  
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }


    // UPDATE BUKU + COVER

public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);

    $data = $request->validate([
        'kode_buku'     => 'required',
        'judul'         => 'required',
        'pengarang'     => 'required',
        'penerbit'      => 'required',
        'tahun_terbit'  => 'required|numeric',
        'stok'          => 'required|numeric',
        'kategori'      => 'required',
        'status'        => 'required',
        'cover'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
    ]);

    // Jika upload cover baru
    if ($request->hasFile('cover')) {
        // hapus cover lama (optional tapi rapi)
        if ($book->cover && file_exists(public_path('covers/' . $book->cover))) {
            unlink(public_path('covers/' . $book->cover));
        }

        $coverName = time() . '.' . $request->cover->extension();
        $request->cover->move(public_path('covers'), $coverName);
        $data['cover'] = $coverName;
    }

    $book->update($data);

    return redirect('/books')->with('success', 'Buku berhasil diperbarui');
}



    // DELETE BUKU

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover && file_exists(public_path('covers/' . $book->cover))) {
            unlink(public_path('covers/' . $book->cover));
        }

        $book->delete();

        return redirect('/books')->with('success', 'Buku berhasil dihapus');
    }

    //search
public function indexm(Request $request)
{
    $query = Book::query();

    if ($request->filled('search')) {
        $query->where('judul', 'like', '%' . $request->search . '%');
    }

    $books = $query->get();

    return view('booksm.indexm', compact('books'));
}
}
