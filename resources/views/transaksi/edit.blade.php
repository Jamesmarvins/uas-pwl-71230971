<x-app-layout>
    <h3>Edit Transaksi Peminjaman</h3>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if (auth()->user()->peran == 'admin')
            <p>
                Peminjam:<br>
                <select name="user_id" required>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id', $transaksi->user_id) == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->peran }})
                        </option>
                    @endforeach
                </select>
            </p>
        @endif

        <p>
            Peralatan:<br>
            <select name="peralatan_id" required>
                @foreach ($peralatan as $alat)
                    <option value="{{ $alat->id }}" {{ old('peralatan_id', $transaksi->peralatan_id) == $alat->id ? 'selected' : '' }}>
                        {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                    </option>
                @endforeach
            </select>
        </p>
        <p>Jumlah:<br><input type="number" name="jumlah" min="1" value="{{ old('jumlah', $transaksi->jumlah) }}" required></p>
        <p>Tanggal Pinjam:<br><input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam) }}" required></p>
        <p>
            Status:<br>
            <select name="status">
                <option value="dipinjam" {{ old('status', $transaksi->status) == 'dipinjam' ? 'selected' : '' }}>dipinjam</option>
                <option value="dikembalikan" {{ old('status', $transaksi->status) == 'dikembalikan' ? 'selected' : '' }}>dikembalikan</option>
            </select>
        </p>
        <p>Tanggal Kembali:<br><input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $transaksi->tanggal_kembali) }}"></p>
        <p>
            <button type="submit">Update</button>
            <a href="{{ route('transaksi.index') }}">Batal</a>
        </p>
    </form>
</x-app-layout>
