<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index() {

        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('User.Peminjaman.index', compact('peminjamans'));
    }

    public function create() {

        $bukus = Buku::where('stok', '>', 0)->get();
        return view('User.Peminjaman.create', compact('bukus'));
    }

    public function store(Request $request) {

        try {
            // Cek apakah user bisa pinjam (tidak di-suspend karena penalty)
            $user = Auth::user();
            if (!$user->canBorrow()) {
                return redirect()->back()->with('error', $user->getPenaltyStatusMessage());
            }

            $validated = $request->validate([
                'buku_id' => 'required|exists:bukus,id',
                'jumlah' => 'required|integer|min:1|max:3',
                'tanggal_kembali' => 'required|date|after_or_equal:today',
            ]);

            // Cek stok buku
            $buku = Buku::findOrFail($validated['buku_id']);
            if ($buku->stok < $validated['jumlah']) {
                return redirect()->back()->with('error', 'Stok buku tidak mencukupi! Stok tersedia: ' . $buku->stok);
            }

            // Cek limit peminjaman user
            $activeBorrows = Peminjaman::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'dipinjam'])
                ->count();
            
            if ($activeBorrows >= $user->max_borrow_limit) {
                return redirect()->back()->with('error', "Anda sudah mencapai batas peminjaman ({$user->max_borrow_limit} buku). Kembalikan buku terlebih dahulu.");
            }

            // Validasi tanggal kembali tidak melebihi max_borrow_days
            $tanggalPinjam = now();
            $tanggalKembali = \Carbon\Carbon::parse($validated['tanggal_kembali']);
            $selisihHari = $tanggalPinjam->diffInDays($tanggalKembali);
            
            if ($selisihHari > $user->max_borrow_days) {
                return redirect()->back()->with('error', "Durasi peminjaman maksimal {$user->max_borrow_days} hari.");
            }

            // Buat peminjaman dengan status pending
            // Stok TIDAK dikurangi dulu, akan dikurangi saat diapprove oleh petugas
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $validated['buku_id'],
                'jumlah' => $validated['jumlah'],
                'tanggal_pinjam' => $tanggalPinjam,
                'deadline' => $validated['tanggal_kembali'],
                'status' => 'pending',
                'is_notified' => false
            ]);

            \Log::info('Peminjaman created successfully', [
                'peminjaman_id' => $peminjaman->id,
                'user_id' => Auth::id(),
                'buku_id' => $validated['buku_id'],
                'tanggal_pinjam' => $tanggalPinjam,
                'deadline' => $validated['tanggal_kembali']
            ]);

            return redirect()->route('user.katalog.index')
                ->with('success', 'Pengajuan peminjaman berhasil! Menunggu persetujuan petugas.');
        } catch (\Exception $e) {
            \Log::error('Error creating peminjaman', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Peminjaman $peminjaman) {

        // Pastikan user hanya bisa lihat peminjaman sendiri
        if ($peminjaman->user_id !== Auth::id()) {
        }

        return view('User.Peminjaman.show', compact('peminjaman'));
    }

    public function returnBook(Peminjaman $peminjaman)
    {
        // Pastikan user hanya bisa mengembalikan peminjaman sendiri
        if ($peminjaman->user_id !== Auth::id()) {
        }

        // Update status menjadi menunggu_pengembalian (pending approval)
        // Tanggal pengembalian akan diisi saat admin/petugas approve
        $peminjaman->update([
            'status' => 'menunggu_pengembalian'
        ]);

        return redirect()->route('user.peminjaman.index')
            ->with('success', 'Pengajuan pengembalian berhasil! Menunggu persetujuan admin/petugas.');
    }

    public function cetakBukti(Peminjaman $peminjaman, Request $request)
    {
        // Pastikan user hanya bisa cetak bukti peminjaman sendiri
        if ($peminjaman->user_id !== Auth::id()) {
        }

        $format = $request->get('format', 'html');

        if ($format === 'pdf') {
            // Generate PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('User.Bukti.peminjaman-pdf', compact('peminjaman'));
            return $pdf->download('bukti-peminjaman-' . $peminjaman->id . '.pdf');
        }

        return view('User.Bukti.peminjaman-pdf', compact('peminjaman'));
    }

}
