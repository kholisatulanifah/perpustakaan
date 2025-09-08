<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'id_buku',
        'id_members',
        'tgl_peminjaman',
        'tgl_pengembalian',
    ];

    // Relasi ke tabel books
    public function book()
    {
        return $this->belongsTo(Book::class, 'id_buku', 'id');
    }

    // Relasi ke tabel members
    public function member()
    {
        return $this->belongsTo(Member::class, 'id_members', 'id');
    }
}
