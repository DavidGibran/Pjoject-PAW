@extends('layouts.admin')

@section('title', 'Tambah Transaksi')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Tambah Transaksi</h1>
    <p class="mb-4">Form pemesanan tiket.</p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_pemesan">Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="{{ old('nama_pemesan') }}" required>
                </div>

                <div class="form-group">
                    <label for="david_gibran_id">Nama Wisata</label>
                    <select name="david_gibran_id" id="david_gibran_id" class="form-control" required>
                        <option value="">-- Pilih Wisata --</option>
                        @foreach ($wisata as $w)
                            <option value="{{ $w->id }}" {{ old('david_gibran_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_wisata }} (Rp {{ number_format($w->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" class="form-control" value="{{ old('tanggal_kunjungan') }}" required>
                </div>

                <div class="form-group">
                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input type="number" name="jumlah_tiket" id="jumlah_tiket" class="form-control" min="1" value="{{ old('jumlah_tiket', 1) }}" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>pending</option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>paid</option>
                        <option value="cancel" {{ old('status') == 'cancel' ? 'selected' : '' }}>cancel</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection
