<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request) {
        
        $query = Peminjaman::with(['user', 'buku']);
        
        // Search functionality
        if ($request->has('q') && !empty($request->q)) {
            $search = trim($request->q);
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
                })
                ->orWhere('status', 'like', "%{$search}%");
            });
        }
        
        // Tampilkan semua peminjaman
        $peminjamen = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $request->q]);
        
        return view('Petugas.Peminjaman.index', compact('peminjamen'));
    }

    public function approve(Peminjaman $peminjaman) {
        
        // Update status menjadi dipinjam (disetujui)
        $peminjaman->update([
            'status' => 'dipinjam'
        ]);

        // Kurangi stok buku sesuai jumlah yang dipinjam
        $jumlah = $peminjaman->jumlah ?? 1;
        $buku = $peminjaman->buku;
        $buku->stok = $buku->stok - $jumlah;
        $buku->save(); // Ini akan update updated_at

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui! Stok buku dikurangi ' . $jumlah . '.');
    }

    public function reject(Peminjaman $peminjaman) {
        
        // Update status menjadi ditolak
        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        // Stok tidak perlu dikembalikan karena tidak pernah dikurangi saat pending

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditolak!');
    }

    public function destroy(Peminjaman $peminjaman) {
        
        // Jika status pending atau ditolak, tidak perlu kembalikan stok (karena stok tidak pernah dikurangi)
        // Jika status dipinjam, kembalikan stok buku sesuai jumlah
        if ($peminjaman->status === 'dipinjam') {
            $jumlah = $peminjaman->jumlah ?? 1;
            $buku = $peminjaman->buku;
            $buku->stok = $buku->stok + $jumlah;
            $buku->save(); // Update updated_at
        }
        
        // Jika status dikembalikan, tidak perlu kembalikan stok (sudah dikembalikan)
        
        $peminjaman->delete();

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function checkNew()
    {
        $newPeminjaman = Peminjaman::with(['user', 'buku'])
            ->where('status', 'pending')
            ->where('is_notified', false)
            ->latest()
            ->get();

        return response()->json([
            'has_new' => $newPeminjaman->count() > 0,
            'count' => $newPeminjaman->count(),
            'data' => $newPeminjaman
        ]);
    }

    public function markNotified(Request $request)
    {
        $ids = $request->input('ids', []);
        
        Peminjaman::whereIn('id', $ids)
            ->update(['is_notified' => true]);

        return response()->json(['success' => true]);
    }

    public function checkStockUpdate()
    {
        // Ambil timestamp terakhir update buku dari cache atau database
        $lastUpdate = \App\Models\Buku::max('updated_at');
        
        return response()->json([
            'last_update' => $lastUpdate,
            'timestamp' => now()->timestamp
        ]);
    }
}
