@extends('layouts.admin')

@section('title', 'Edit Transaksi')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Edit Transaksi</h1>
    <p class="mb-4">Ubah data pemesanan tiket.</p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_pemesan">Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', $transaksi->nama_pemesan) }}" required>
                </div>

                <div class="form-group">
                    <label for="david_gibran_id">Nama Wisata</label>
                    <select name="david_gibran_id" id="david_gibran_id" class="form-control" required>
                        <option value="">-- Pilih Wisata --</option>
                        @foreach ($wisata as $w)
                            <option value="{{ $w->id }}" {{ old('david_gibran_id', $transaksi->david_gibran_id) == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_wisata }} (Rp {{ number_format($w->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" class="form-control" value="{{ old('tanggal_kunjungan', $transaksi->tanggal_kunjungan) }}" required>
                </div>

                <div class="form-group">
                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input type="number" name="jumlah_tiket" id="jumlah_tiket" class="form-control" min="1" value="{{ old('jumlah_tiket', $transaksi->jumlah_tiket) }}" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending" {{ old('status', $transaksi->status) == 'pending' ? 'selected' : '' }}>pending</option>
                        <option value="paid" {{ old('status', $transaksi->status) == 'paid' ? 'selected' : '' }}>paid</option>
                        <option value="cancel" {{ old('status', $transaksi->status) == 'cancel' ? 'selected' : '' }}>cancel</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
