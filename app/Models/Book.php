<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

protected $fillable = [
    'kode_buku',
    'judul',
    'pengarang',
    'penerbit',
    'tahun_terbit',
    'kategori',
    'stok',
    'cover',
    'status',
];


    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id');
    }
}
