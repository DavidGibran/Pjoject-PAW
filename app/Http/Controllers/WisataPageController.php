<?php

namespace App\Http\Controllers;

use App\Models\davidGibran;
use Illuminate\View\View;

class WisataPageController extends Controller
{
    /**
     * Tampilkan daftar wisata dalam tampilan kartu.
     */
    public function index(): View
    {
        $data = davidGibran::latest()->paginate(9);

        return view('wisata', compact('data'));
    }
}
