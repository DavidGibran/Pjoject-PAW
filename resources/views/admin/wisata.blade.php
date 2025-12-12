@extends('layouts.admin')

@section('title', 'Wisata')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Tabel Destinasi Wisata</h1>
    <p class="mb-4">Admin Travel</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Wisata</h6>
            <a href="/adminAdd" class="btn btn-primary btn-sm">Tambah</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Wisata</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $dt)
                            <tr>
                                <td>{{ $data->firstItem() + $loop->index }}</td>
                                <td>{{ $dt->nama_wisata }}</td>
                                <td>{{ $dt->lokasi }}</td>
                                <td>{{ $dt->kategori?->nama_kategori ?? '-' }}</td>
                                <td>{{ $dt->deskripsi }}</td>
                                <td>{{ number_format($dt->harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="/adminEdit/{{ $dt->id }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/delete/{{ $dt->id }}" class="btn btn-danger btn-sm m-1">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Data belum tersedia.</td>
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
