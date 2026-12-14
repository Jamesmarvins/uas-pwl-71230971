<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@lab.ukdw.ac.id',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        $james = User::create([
            'name' => 'James Marvin',
            'email' => 'james@lab.ukdw.ac.id',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $delvin = User::create([
            'name' => 'Delvin',
            'email' => 'delvin@lab.ukdw.ac.id',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $alat1 = Peralatan::create([
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Mikroskop Binokuler',
            'kategori' => 'Optik',
            'stok' => 8,
            'kondisi' => 'baik',
        ]);

        $alat2 = Peralatan::create([
            'kode_alat' => 'LAB-002',
            'nama_alat' => 'Osiloskop Digital 100MHz',
            'kategori' => 'Elektronika',
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        $alat3 = Peralatan::create([
            'kode_alat' => 'LAB-003',
            'nama_alat' => 'Multimeter Digital',
            'kategori' => 'Elektronika',
            'stok' => 12,
            'kondisi' => 'baik',
        ]);

        $alat4 = Peralatan::create([
            'kode_alat' => 'LAB-004',
            'nama_alat' => 'Arduino Uno R3 Kit',
            'kategori' => 'Mikrokontroler',
            'stok' => 15,
            'kondisi' => 'baik',
        ]);

        $alat5 = Peralatan::create([
            'kode_alat' => 'LAB-005',
            'nama_alat' => 'Power Supply DC 30V',
            'kategori' => 'Elektronika',
            'stok' => 4,
            'kondisi' => 'rusak_ringan',
        ]);

        $alat6 = Peralatan::create([
            'kode_alat' => 'LAB-006',
            'nama_alat' => 'Crimping Tool RJ45',
            'kategori' => 'Jaringan',
            'stok' => 10,
            'kondisi' => 'baik',
        ]);

        // Transaksi contoh (stok sudah disesuaikan di bawah)
        TransaksiPeminjaman::create([
            'user_id' => $james->id,
            'peralatan_id' => $alat4->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-10',
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);
        $alat4->decrement('stok', 2);

        TransaksiPeminjaman::create([
            'user_id' => $james->id,
            'peralatan_id' => $alat3->id,
            'jumlah' => 1,
            'tanggal_pinjam' => '2026-12-05',
            'tanggal_kembali' => '2026-12-08',
            'status' => 'dikembalikan',
        ]);

        TransaksiPeminjaman::create([
            'user_id' => $delvin->id,
            'peralatan_id' => $alat2->id,
            'jumlah' => 1,
            'tanggal_pinjam' => '2026-12-11',
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);
        $alat2->decrement('stok', 1);

        TransaksiPeminjaman::create([
            'user_id' => $delvin->id,
            'peralatan_id' => $alat6->id,
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-01',
            'tanggal_kembali' => '2026-12-04',
            'status' => 'dikembalikan',
        ]);
    }
}
