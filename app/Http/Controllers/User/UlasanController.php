<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function index(Request $request) {

        // Ambil buku yang sudah dikembalikan oleh user (hanya yang sudah selesai dipinjam)
        $bukuDipinjam = Peminjaman::with(['buku.kategori'])
            ->where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->latest()
            ->get();

        // Ambil buku_id dari query parameter jika ada
        $selectedBukuId = $request->query('buku_id');

        return view('User.Ulasan.index', compact('bukuDipinjam', 'selectedBukuId'));
    }

    public function create(Request $request) {
        
        $buku_id = $request->query('buku_id');
        
        // Ambil buku yang sudah dikembalikan oleh user
        $bukuDipinjam = Peminjaman::with(['buku.kategori'])
            ->where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->latest()
            ->get();

        // Jika ada buku_id dari parameter, cari buku tersebut
        $selectedBuku = null;
        if ($buku_id) {
            $selectedBuku = $bukuDipinjam->where('buku_id', $buku_id)->first();
        }

        return view('User.Ulasan.create', compact('bukuDipinjam', 'selectedBuku', 'buku_id'));
    }

    public function store(Request $request) {

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string'
        ]);

        // Cek apakah user sudah pernah memberikan ulasan untuk buku ini
        $existingUlasan = Ulasan::where('user_id', Auth::id())
            ->where('buku_id', $request->buku_id)
            ->first();

        if ($existingUlasan) {
            // Update ulasan yang sudah ada
            $existingUlasan->update([
                'rating' => $request->rating,
                'ulasan' => $request->ulasan
            ]);
            
            return redirect()->route('user.ulasan.index')
                ->with('success', 'Ulasan berhasil diperbarui!');
        }

        // Simpan ulasan baru
        Ulasan::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan
        ]);
        
        return redirect()->route('user.ulasan.index')
            ->with('success', 'Ulasan berhasil dikirim!');
    }
}
