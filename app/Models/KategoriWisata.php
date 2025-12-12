<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DavidGibran;

class KategoriWisata extends Model
{
    use HasFactory;

    protected $table = 'kategori_wisata';

    protected $fillable = [
        'nama_kategori',
        'keterangan',
    ];

    public function wisata()
    {
        return $this->hasMany(DavidGibran::class, 'kategori_id');
    }
}
