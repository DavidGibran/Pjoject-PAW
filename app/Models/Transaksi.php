<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DavidGibran;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'david_gibran_id',
        'nama_pemesan',
        'tanggal_kunjungan',
        'jumlah_tiket',
        'total_harga',
        'status',
    ];

    protected $table = 'transaksi';

    public function wisata()
    {
        return $this->belongsTo(DavidGibran::class, 'david_gibran_id');
    }
}
