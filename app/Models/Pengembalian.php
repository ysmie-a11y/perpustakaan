<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;
    protected $fillable = ['peminjaman_id', 'tanggal_kembali'];
    // Pengembalian.php
    public function peminjaman()
{
    return $this->belongsTo(Peminjamen::class);
}
}

