<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahAlat = Peralatan::count();

        if (Auth::user()->peran == 'admin') {
            $jumlahDipinjam = TransaksiPeminjaman::where('status', 'dipinjam')->count();
        } else {
            $jumlahDipinjam = TransaksiPeminjaman::where('user_id', Auth::id())
                ->where('status', 'dipinjam')
                ->count();
        }

        return view('dashboard', compact('jumlahAlat', 'jumlahDipinjam'));
    }
}
