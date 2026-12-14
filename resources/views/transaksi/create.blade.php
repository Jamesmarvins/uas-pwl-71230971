<x-app-layout>
    <h3>Form Peminjaman Alat</h3>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        @if (auth()->user()->peran == 'admin')
            <p>
                Peminjam:<br>
                <select name="user_id" required>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id', auth()->id()) == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->peran }})
                        </option>
                    @endforeach
                </select>
            </p>
        @endif

        <p>
            Peralatan:<br>
            <select name="peralatan_id" required>
                <option value="">-- Pilih Alat --</option>
                @foreach ($peralatan as $alat)
                    <option value="{{ $alat->id }}" {{ old('peralatan_id') == $alat->id ? 'selected' : '' }}>
                        {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>Jumlah:<br><input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required></p>
        <p>Tanggal Pinjam:<br><input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required></p>
        <p>
            <button type="submit">Simpan</button>
            <a href="{{ route('transaksi.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
