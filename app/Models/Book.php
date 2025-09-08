<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    protected $primaryKey = 'id_buku';
    protected $fillable = ['judul', 'penerbit', 'thn_terbit'];

    public function peminjaman() {
        return $this->hasMany(Peminjaman::class, 'id_buku');
    }
}
