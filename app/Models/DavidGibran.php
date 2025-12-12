<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriWisata;
use App\Models\Transaksi;

class DavidGibran extends Model
{
    use HasFactory;
    protected $table = 'david_gibrans';

    protected $fillable = [
        'nama_wisata',
        'lokasi',
        'deskripsi',
        'harga',
        'kategori_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriWisata::class, 'kategori_id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'david_gibran_id');
    }
}
