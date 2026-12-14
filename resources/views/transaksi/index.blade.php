<x-app-layout>
    <h3>Data Peminjaman</h3>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('transaksi.create') }}">Pinjam Alat</a> |
        <a href="{{ route('laporan.pdf') }}" target="_blank">Cetak PDF</a>
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                @if (auth()->user()->peran == 'admin')
                    <th>Peminjam</th>
                @endif
                <th>Peralatan</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    @if (auth()->user()->peran == 'admin')
                        <td>{{ $item->user->name }}</td>
                    @endif
                    <td>{{ $item->peralatan->kode_alat }} - {{ $item->peralatan->nama_alat }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                    <td>
                        @if ($item->status == 'dipinjam')
                            <form action="{{ route('transaksi.kembalikan', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Kembalikan alat ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Kembalikan</button>
                            </form> |
                        @endif
                        <a href="{{ route('transaksi.edit', $item->id) }}">Edit</a> |
                        <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
