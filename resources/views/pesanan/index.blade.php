@extends('layout')

@section('title', 'Data Pesanan')

@section('content')
<h2 class="mb-3">Daftar Pesanan</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Total Harga</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pesanan as $ps)
        <tr>
            <td>{{ $ps->id }}</td>
            <td>{{ $ps->tanggal_pesanan }}</td>
            <td>Rp {{ number_format($ps->total_harga, 0, ',', '.') }}</td>
            <td>
                <span class="badge bg-{{ $ps->status == 'selesai' ? 'success' : 'warning' }}">
                    {{ ucfirst($ps->status) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
