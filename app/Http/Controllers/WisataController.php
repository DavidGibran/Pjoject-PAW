<?php

namespace App\Http\Controllers;

use App\Models\DavidGibran;

class WisataController extends Controller
{
    public function index()
    {
        $data = DavidGibran::with('kategori')->paginate(10);

        return view('admin.wisata', compact('data'));
    }
}
