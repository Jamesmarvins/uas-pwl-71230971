<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Peminjaman Alat Lab</title>
</head>
<body>
    <div>
        <a href="{{ route('dashboard') }}">Dashboard</a> |
        <a href="{{ route('peralatan.index') }}">Peralatan</a> |
        <a href="{{ route('transaksi.index') }}">Peminjaman</a> |
        <a href="{{ route('laporan.pdf') }}" target="_blank">Laporan PDF</a> |
        {{ auth()->user()->name }} ({{ auth()->user()->peran }})
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    <hr>

    {{ $slot }}
</body>
</html>
