<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjamen extends Model
{
    use HasFactory;

    // 🔥 SESUAIKAN DENGAN NAMA TABEL DI DATABASE KAMU
    protected $table = 'peminjamen'; // <-- ganti kalau beda

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_peminjaman',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }
}