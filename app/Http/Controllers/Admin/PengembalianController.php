<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['dipinjam', 'menunggu_pengembalian', 'dikembalikan']);
        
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
        
        $pengembalian = $query->orderBy('created_at', 'desc')->paginate(10);
        
        foreach ($pengembalian as $item) {
            if ($item->status == 'dipinjam' || $item->status == 'menunggu_pengembalian') {
                $now = Carbon::now()->startOfDay();
                $deadline = Carbon::parse($item->deadline)->startOfDay();
                
                if ($now->gt($deadline)) {
                    $hariTerlambat = $now->diffInDays($deadline);
                    $item->estimasi_penalty = $hariTerlambat;
                } else {
                    $item->estimasi_penalty = 0;
                }
            }
        }
        
        return view('Admin.Pengembalian.index', compact('pengembalian'));
    }

    public function process($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        $tanggalKembali = Carbon::now()->startOfDay();
        $deadline = Carbon::parse($peminjaman->deadline)->startOfDay();
        $penaltyPoints = 0;
        
        if ($tanggalKembali->gt($deadline)) {
            $hariTerlambat = $tanggalKembali->diffInDays($deadline);
            $penaltyPoints = $hariTerlambat;
            
            $peminjaman->user->addPenalty($penaltyPoints);
        }
        
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_pengembalian' => Carbon::now(),
            'denda' => 0
        ]);

        $jumlah = $peminjaman->jumlah ?? 1;
        $peminjaman->buku->increment('stok', $jumlah);

        $message = 'Pengembalian berhasil diproses! ';
        if ($penaltyPoints > 0) {
            $message .= "User mendapat {$penaltyPoints} poin penalty. Total poin: {$peminjaman->user->penalty_points}";
        } else {
            $message .= 'Tidak ada penalty.';
        }
        $message .= ' Transaksi selesai.';
        
        return redirect()->route('admin.pengembalian.index')
            ->with('success', $message);
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status === 'dipinjam') {
            $jumlah = $peminjaman->jumlah ?? 1;
            $peminjaman->buku->increment('stok', $jumlah);
        }
        
        $peminjaman->delete();

        return redirect()->route('admin.pengembalian.index')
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
