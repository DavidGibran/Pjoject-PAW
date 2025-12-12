@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Dashboard</h1>
    <p class="mb-4">Ringkasan data wisata.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Kategori Wisata</td>
                            <td>{{ $totalKategori }}</td>
                        </tr>
                        <tr>
                            <td>Destinasi Wisata</td>
                            <td>{{ $totalWisata }}</td>
                        </tr>
                        <tr>
                            <td>Transaksi</td>
                            <td>{{ $totalTransaksi }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
