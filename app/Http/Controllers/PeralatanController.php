<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::all();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:peralatan,kode_alat',
            'nama_alat' => 'required',
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan',
        ]);

        Peralatan::create([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()->route('peralatan.index')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $peralatan = Peralatan::findOrFail($id);
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, $id)
    {
        $peralatan = Peralatan::findOrFail($id);

        $request->validate([
            'kode_alat' => 'required|unique:peralatan,kode_alat,' . $peralatan->id,
            'nama_alat' => 'required',
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan',
        ]);

        $peralatan->update([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()->route('peralatan.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $peralatan = Peralatan::findOrFail($id);

        if ($peralatan->transaksiPeminjaman()->where('status', 'dipinjam')->count() > 0) {
            return redirect()->route('peralatan.index')->with('error', 'Alat masih dipinjam, tidak bisa dihapus');
        }

        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Data berhasil dihapus');
    }
}
