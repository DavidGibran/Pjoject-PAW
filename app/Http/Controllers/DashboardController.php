<?php

namespace App\Http\Controllers;

use App\Models\KategoriWisata;
use App\Models\DavidGibran;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = KategoriWisata::count();
        $totalWisata = DavidGibran::count();
        $totalTransaksi = Transaksi::count();

        return view('admin.dashboard', compact('totalKategori', 'totalWisata', 'totalTransaksi'));
    }
}
