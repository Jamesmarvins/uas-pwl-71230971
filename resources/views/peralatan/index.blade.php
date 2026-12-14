<x-app-layout>
    <h3>Data Peralatan</h3>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if (auth()->user()->peran == 'admin')
        <p><a href="{{ route('peralatan.create') }}">Tambah Peralatan</a></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                @if (auth()->user()->peran == 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($peralatan as $index => $alat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alat->kode_alat }}</td>
                    <td>{{ $alat->nama_alat }}</td>
                    <td>{{ $alat->kategori }}</td>
                    <td>{{ $alat->stok }}</td>
                    <td>{{ $alat->kondisi }}</td>
                    @if (auth()->user()->peran == 'admin')
                        <td>
                            <a href="{{ route('peralatan.edit', $alat->id) }}">Edit</a> |
                            <form action="{{ route('peralatan.destroy', $alat->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>
