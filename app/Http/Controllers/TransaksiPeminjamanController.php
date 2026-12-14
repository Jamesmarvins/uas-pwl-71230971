<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiPeminjamanController extends Controller
{
    public function index()
    {
        if (Auth::user()->peran == 'admin') {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->get();
        } else {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
                ->where('user_id', Auth::id())
                ->get();
        }

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $peralatan = Peralatan::all();
        $users = Auth::user()->peran == 'admin' ? User::all() : [];

        return view('transaksi.create', compact('peralatan', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peralatan_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $alat = Peralatan::findOrFail($request->peralatan_id);

        if ($alat->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi');
        }

        $userId = Auth::id();
        if (Auth::user()->peran == 'admin' && $request->user_id) {
            $userId = $request->user_id;
        }

        TransaksiPeminjaman::create([
            'user_id' => $userId,
            'peralatan_id' => $alat->id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        $alat->stok = $alat->stok - $request->jumlah;
        $alat->save();

        return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil disimpan');
    }

    public function edit($id)
    {
        $transaksi = TransaksiPeminjaman::findOrFail($id);

        if (Auth::user()->peran != 'admin' && $transaksi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $peralatan = Peralatan::all();
        $users = Auth::user()->peran == 'admin' ? User::all() : [];

        return view('transaksi.edit', compact('transaksi', 'peralatan', 'users'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = TransaksiPeminjaman::findOrFail($id);

        if (Auth::user()->peran != 'admin' && $transaksi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $request->validate([
            'peralatan_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        // kembalikan stok lama jika sebelumnya dipinjam
        if ($transaksi->status == 'dipinjam') {
            $alatLama = Peralatan::findOrFail($transaksi->peralatan_id);
            $alatLama->stok = $alatLama->stok + $transaksi->jumlah;
            $alatLama->save();
        }

        $alatBaru = Peralatan::findOrFail($request->peralatan_id);

        if ($request->status == 'dipinjam') {
            if ($alatBaru->stok < $request->jumlah) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi');
            }
            $alatBaru->stok = $alatBaru->stok - $request->jumlah;
            $alatBaru->save();
            $tglKembali = null;
        } else {
            $tglKembali = $request->tanggal_kembali ? $request->tanggal_kembali : date('Y-m-d');
        }

        $transaksi->update([
            'user_id' => Auth::user()->peran == 'admin' && $request->user_id ? $request->user_id : $transaksi->user_id,
            'peralatan_id' => $request->peralatan_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $tglKembali,
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diubah');
    }

    public function kembalikan($id)
    {
        $transaksi = TransaksiPeminjaman::findOrFail($id);

        if (Auth::user()->peran != 'admin' && $transaksi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        if ($transaksi->status == 'dipinjam') {
            $alat = Peralatan::findOrFail($transaksi->peralatan_id);
            $alat->stok = $alat->stok + $transaksi->jumlah;
            $alat->save();

            $transaksi->status = 'dikembalikan';
            $transaksi->tanggal_kembali = date('Y-m-d');
            $transaksi->save();
        }

        return redirect()->route('transaksi.index')->with('success', 'Alat sudah dikembalikan');
    }

    public function destroy($id)
    {
        $transaksi = TransaksiPeminjaman::findOrFail($id);

        if (Auth::user()->peran != 'admin' && $transaksi->user_id != Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        if ($transaksi->status == 'dipinjam') {
            $alat = Peralatan::findOrFail($transaksi->peralatan_id);
            $alat->stok = $alat->stok + $transaksi->jumlah;
            $alat->save();
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
