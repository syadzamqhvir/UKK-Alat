<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    /*
    RELASI KE USER
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    RELASI KE ALAT
    */
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}

