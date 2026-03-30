<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    public function index() {

        // Ambil peminjaman yang sudah dikembalikan oleh user ini
        $pengembalians = Peminjaman::with('buku', 'user')
            ->where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->latest()
            ->paginate(10);

        return view('User.Pengembalian.index', compact('pengembalians'));
    }

    public function show(Peminjaman $pengembalian) {

        // Pastikan user hanya bisa lihat pengembalian sendiri
        if ($pengembalian->user_id !== Auth::id()) {
        }

        return view('User.Pengembalian.show', compact('pengembalian'));
    }

    public function cetakBukti(Peminjaman $pengembalian, Request $request)
    {
        // Pastikan user hanya bisa cetak bukti pengembalian sendiri
        if ($pengembalian->user_id !== Auth::id()) {
        }

        // Pastikan statusnya sudah dikembalikan
        if ($pengembalian->status !== 'dikembalikan') {
        }

        $format = $request->get('format', 'html');

        if ($format === 'pdf') {
            // Generate PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('User.Bukti.pengembalian-pdf', ['peminjaman' => $pengembalian]);
            return $pdf->download('bukti-pengembalian-' . $pengembalian->id . '.pdf');
        }

        return view('User.Bukti.pengembalian-pdf', ['peminjaman' => $pengembalian]);
    }

}
