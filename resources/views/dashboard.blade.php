<x-app-layout>
    <h4>Dashboard</h4>
    <p>Halo, {{ auth()->user()->name }} ({{ auth()->user()->peran }}).</p>
    <p>Jumlah jenis peralatan: {{ $jumlahAlat }} | Sedang dipinjam: {{ $jumlahDipinjam }}</p>
</x-app-layout>
