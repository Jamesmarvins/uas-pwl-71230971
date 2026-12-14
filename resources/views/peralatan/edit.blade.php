<x-app-layout>
    <h3>Edit Peralatan</h3>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('peralatan.update', $peralatan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>Kode Alat:<br><input type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}" required></p>
        <p>Nama Alat:<br><input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" required></p>
        <p>Kategori:<br><input type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori) }}" required></p>
        <p>Stok:<br><input type="number" name="stok" min="0" value="{{ old('stok', $peralatan->stok) }}" required></p>
        <p>
            Kondisi:<br>
            <select name="kondisi">
                <option value="baik" {{ old('kondisi', $peralatan->kondisi) == 'baik' ? 'selected' : '' }}>baik</option>
                <option value="rusak_ringan" {{ old('kondisi', $peralatan->kondisi) == 'rusak_ringan' ? 'selected' : '' }}>rusak_ringan</option>
            </select>
        </p>
        <p>
            <button type="submit">Update</button>
            <a href="{{ route('peralatan.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
