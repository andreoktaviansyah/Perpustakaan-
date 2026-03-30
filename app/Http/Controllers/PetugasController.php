<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalKategori = \App\Models\Kategori::count();
        $totalBuku = \App\Models\Buku::count();
        $totalPeminjaman = \App\Models\Peminjaman::count();
        $totalPengembalian = \App\Models\Peminjaman::where('status', 'dikembalikan')->count();

        // Notification Badge - Peminjaman Pending
        $peminjamanPending = \App\Models\Peminjaman::where('status', 'pending')->count();

        // Statistik Peminjaman 7 Hari Terakhir
        $statistikPeminjaman = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i);
            $jumlah = \App\Models\Peminjaman::whereDate('created_at', $tanggal->format('Y-m-d'))->count();
            $statistikPeminjaman[] = [
                'tanggal' => $tanggal->format('d M'),
                'jumlah' => $jumlah
            ];
        }

        return view('Petugas.Dashboard.dashboard', compact(
            'totalKategori',
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian',
            'peminjamanPending',
            'statistikPeminjaman'
        ));
    }
}
