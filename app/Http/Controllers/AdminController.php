<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalKategori = Kategori::count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalUser = User::where('role', 'user')->count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
        $totalUlasan = Ulasan::count();

        // Notification Badge - Peminjaman Pending
        $peminjamanPending = Peminjaman::where('status', 'pending')->count();

        return view('Admin.Dashboard.dashboard', compact(
            'totalKategori',
            'totalPetugas',
            'totalUser',
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian',
            'totalUlasan',
            'peminjamanPending'
        ));
    }
}
