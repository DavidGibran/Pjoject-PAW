@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Tabel Transaksi</h1>
    <p class="mb-4">Riwayat pemesanan tiket.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Transaksi</h6>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">Tambah Transaksi</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pemesan</th>
                            <th>Nama Wisata</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Jumlah Tiket</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $dt)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ $dt->nama_pemesan }}</td>
                                <td>{{ $dt->wisata?->nama_wisata ?? '-' }}</td>
                                <td>{{ $dt->tanggal_kunjungan }}</td>
                                <td>{{ $dt->jumlah_tiket }}</td>
                                <td>{{ number_format($dt->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $dt->status }}</td>
                                <td>
                                    <a href="{{ route('transaksi.edit', $dt->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('transaksi.destroy', $dt->id) }}" class="btn btn-danger btn-sm m-1"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Data belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
