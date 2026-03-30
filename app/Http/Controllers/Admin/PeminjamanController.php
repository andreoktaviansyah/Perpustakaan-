<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);
        
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($query) use ($search) {
                    $query->where('judul', 'like', "%{$search}%");
                });
            });
        }
        
        $peminjamen = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('Admin.Peminjaman.index', compact('peminjamen'));
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'dipinjam'
        ]);

        $buku = $peminjaman->buku;
        $jumlah = $peminjaman->jumlah ?? 1;
        
        if ($buku->stok >= $jumlah) {
            $buku->stok = $buku->stok - $jumlah;
            $buku->save(); // Ini akan update updated_at
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui! Stok buku dikurangi ' . $jumlah . '.');
    }

    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditolak!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status === 'dipinjam') {
            $jumlah = $peminjaman->jumlah ?? 1;
            $buku = $peminjaman->buku;
            $buku->stok = $buku->stok + $jumlah;
            $buku->save(); // Update updated_at
        }
        
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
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
