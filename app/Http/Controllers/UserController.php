<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Peminjaman;

class UserController extends Controller
{
    public function dashboard() {

        $userId = Auth::id();
        
        // Total buku yang tersedia di perpustakaan
        $totalBuku = Buku::count();
        
        // Total peminjaman user ini (semua status)
        $totalPeminjaman = Peminjaman::where('user_id', $userId)->count();
        
        // Total pengembalian user ini (status dikembalikan)
        $totalPengembalian = Peminjaman::where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->count();
        
        // Buku yang sedang dipinjam (status approved)
        $bukuDipinjam = Peminjaman::where('user_id', $userId)
            ->where('status', 'approved')
            ->count();
        
        // Peminjaman pending (menunggu persetujuan)
        $peminjamanPending = Peminjaman::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        return view('User.Dashboard.dashboard', compact(
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian',
            'bukuDipinjam',
            'peminjamanPending'
        ));
    }
}
