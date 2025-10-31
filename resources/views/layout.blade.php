<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Toko Online</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="{{ route('pelanggan.index') }}" class="nav-link">Pelanggan</a></li>
            <li class="nav-item"><a href="{{ route('produk.index') }}" class="nav-link">Produk</a></li>
            <li class="nav-item"><a href="{{ route('pesanan.index') }}" class="nav-link">Pesanan</a></li>
            <li class="nav-item"><a href="{{ route('detail_pesanan.index') }}" class="nav-link">Detail Pesanan</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
