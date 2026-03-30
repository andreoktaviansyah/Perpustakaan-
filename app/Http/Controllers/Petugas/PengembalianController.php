<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request) {
        
        $query = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['dipinjam', 'menunggu_pengembalian', 'dikembalikan']);
        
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
        
        // Tampilkan semua pengembalian (status dikembalikan, dipinjam, dan menunggu_pengembalian)
        $pengembalian = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $request->q]);
        
        // Hitung estimasi penalty untuk setiap item
        foreach ($pengembalian as $item) {
            if ($item->status == 'dipinjam' || $item->status == 'menunggu_pengembalian') {
                $now = Carbon::now()->startOfDay();
                $deadline = Carbon::parse($item->deadline)->startOfDay();
                
                // Jika sekarang LEBIH BESAR dari deadline (sudah lewat deadline)
                if ($now->gt($deadline)) {
                    // Hitung hari terlambat
                    $hariTerlambat = $now->diffInDays($deadline);
                    $item->estimasi_penalty = $hariTerlambat; // poin penalty
                } else {
                    // Belum lewat deadline, tidak ada penalty
                    $item->estimasi_penalty = 0;
                }
            }
        }
        
        return view('Petugas.Pengembalian.index', compact('pengembalian'));
    }

    public function process($id) {
        
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Hitung penalty points jika terlambat
        $tanggalKembali = Carbon::now()->startOfDay();
        $deadline = Carbon::parse($peminjaman->deadline)->startOfDay();
        $penaltyPoints = 0;
        
        // Jika tanggal kembali LEBIH BESAR dari deadline (terlambat)
        if ($tanggalKembali->gt($deadline)) {
            // Hitung hari terlambat
            $hariTerlambat = $tanggalKembali->diffInDays($deadline);
            $penaltyPoints = $hariTerlambat; // 1 poin per hari keterlambatan
            
            // Tambahkan penalty ke user
            $peminjaman->user->addPenalty($penaltyPoints);
        }
        
        // Update status menjadi dikembalikan (Sudah Dikembalikan)
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_pengembalian' => Carbon::now(),
            'denda' => 0 // Tidak ada denda uang lagi
        ]);

        // Kembalikan stok buku sesuai jumlah yang dipinjam
        $jumlah = $peminjaman->jumlah ?? 1;
        $peminjaman->buku->increment('stok', $jumlah);

        // Transaksi selesai
        $message = 'Pengembalian berhasil diproses! ';
        if ($penaltyPoints > 0) {
            $message .= "User mendapat {$penaltyPoints} poin penalty. Total poin: {$peminjaman->user->penalty_points}";
        } else {
            $message .= 'Tidak ada penalty.';
        }
        $message .= ' Transaksi selesai.';
        
        return redirect()->route('petugas.pengembalian.index')
            ->with('success', $message);
    }

    public function destroy($id) {
        
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Jika status dikembalikan, tidak perlu kembalikan stok (sudah dikembalikan saat proses)
        // Jika status dipinjam, kembalikan stok sesuai jumlah
        if ($peminjaman->status === 'dipinjam') {
            $jumlah = $peminjaman->jumlah ?? 1;
            $peminjaman->buku->increment('stok', $jumlah);
        }
        
        $peminjaman->delete();

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus!');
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

    public function checkNewPengembalian()
    {
        $newPengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status', 'menunggu_pengembalian')
            ->where('is_return_notified', false)
            ->latest()
            ->get();

        return response()->json([
            'has_new' => $newPengembalian->count() > 0,
            'count' => $newPengembalian->count(),
            'data' => $newPengembalian
        ]);
    }

    public function markReturnNotified(Request $request)
    {
        $ids = $request->input('ids', []);
        
        Peminjaman::whereIn('id', $ids)
            ->update(['is_return_notified' => true]);

        return response()->json(['success' => true]);
    }
}
