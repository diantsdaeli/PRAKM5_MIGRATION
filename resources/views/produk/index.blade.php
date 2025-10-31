@extends('layout')

@section('title', 'Data Produk')

@section('content')
<h2 class="mb-3">Daftar Produk</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produk as $pr)
        <tr>
            <td>{{ $pr->id }}</td>
            <td>{{ $pr->nama }}</td>
            <td>Rp {{ number_format($pr->harga, 0, ',', '.') }}</td>
            <td>{{ $pr->stok }}</td>
            <td>{{ $pr->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
