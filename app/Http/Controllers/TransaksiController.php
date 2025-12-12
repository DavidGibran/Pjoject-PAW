<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DavidGibran;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with('wisata')->paginate(10);

        return view('admin.transaksi', compact('data'));
    }

    public function create()
    {
        $wisata = DavidGibran::orderBy('nama_wisata')->get();
        return view('admin.transaksi-create', compact('wisata'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'david_gibran_id'   => ['required','exists:david_gibrans,id'],
            'nama_pemesan'      => ['required','string','max:255'],
            'tanggal_kunjungan' => ['required','date'],
            'jumlah_tiket'      => ['required','integer','min:1'],
            'status'            => ['nullable','string','max:50'],
        ]);

        $wisata = DavidGibran::find($validated['david_gibran_id']);
        $totalHarga = ($wisata->harga ?? 0) * $validated['jumlah_tiket'];

        Transaksi::create([
            'david_gibran_id'   => $validated['david_gibran_id'],
            'nama_pemesan'      => $validated['nama_pemesan'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jumlah_tiket'      => $validated['jumlah_tiket'],
            'total_harga'       => $totalHarga,
            'status'            => $validated['status'] ?? 'pending',
        ]);

        return redirect()->route('transaksi.index');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $wisata = DavidGibran::orderBy('nama_wisata')->get();

        return view('admin.transaksi-edit', compact('transaksi', 'wisata'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validated = $request->validate([
            'david_gibran_id'   => ['required','exists:david_gibrans,id'],
            'nama_pemesan'      => ['required','string','max:255'],
            'tanggal_kunjungan' => ['required','date'],
            'jumlah_tiket'      => ['required','integer','min:1'],
            'status'            => ['nullable','string','max:50'],
        ]);

        $wisata = DavidGibran::find($validated['david_gibran_id']);
        $totalHarga = ($wisata->harga ?? 0) * $validated['jumlah_tiket'];

        $transaksi->update([
            'david_gibran_id'   => $validated['david_gibran_id'],
            'nama_pemesan'      => $validated['nama_pemesan'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jumlah_tiket'      => $validated['jumlah_tiket'],
            'total_harga'       => $totalHarga,
            'status'            => $validated['status'] ?? 'pending',
        ]);

        return redirect()->route('transaksi.index');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index');
    }
}
