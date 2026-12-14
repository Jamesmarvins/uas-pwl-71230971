<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function pdf()
    {
        if (Auth::user()->peran == 'admin') {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])->get();
        } else {
            $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
                ->where('user_id', Auth::id())
                ->get();
        }

        $pdf = Pdf::loadView('laporan.pdf', compact('transaksi'));
        return $pdf->stream('laporan-peminjaman.pdf');
    }
}