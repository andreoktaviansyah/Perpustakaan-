<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index() {
        
        return view('Petugas.Laporan.index');
    }

    public function cetakBuku(Request $request)
    {
        $bukus = Buku::with('kategori')->get();
        $format = $request->get('format', 'view');

        if ($format === 'pdf') {
            return $this->exportBukuPDF($bukus);
        } elseif ($format === 'excel') {
            return $this->exportBukuExcel($bukus);
        }

        return view('Petugas.Laporan.cetak-buku', compact('bukus'));
    }

    public function cetakPeminjaman(Request $request)
    {
        $peminjamen = Peminjaman::with(['user', 'buku'])->get();
        $format = $request->get('format', 'view');

        if ($format === 'pdf') {
            return $this->exportPeminjamanPDF($peminjamen);
        } elseif ($format === 'excel') {
            return $this->exportPeminjamanExcel($peminjamen);
        }

        return view('Petugas.Laporan.cetak-peminjaman', compact('peminjamen'));
    }

    public function cetakPengembalian(Request $request)
    {
        $pengembalian = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->get();
        $format = $request->get('format', 'view');

        if ($format === 'pdf') {
            return $this->exportPengembalianPDF($pengembalian);
        } elseif ($format === 'excel') {
            return $this->exportPengembalianExcel($pengembalian);
        }

        return view('Petugas.Laporan.cetak-pengembalian', compact('pengembalian'));
    }

    // Export PDF Methods
    private function exportBukuPDF($bukus)
    {

        $html = view('Petugas.Laporan.pdf.buku', compact('bukus'))->render();
        return $this->generatePDF($html, 'Laporan_Data_Buku_' . date('Y-m-d') . '.pdf');
    }

    private function exportPeminjamanPDF($peminjamen)
    {

        $html = view('Petugas.Laporan.pdf.peminjaman', compact('peminjamen'))->render();
        return $this->generatePDF($html, 'Laporan_Peminjaman_' . date('Y-m-d') . '.pdf');
    }

    private function exportPengembalianPDF($pengembalian)
    {

        $html = view('Petugas.Laporan.pdf.pengembalian', compact('pengembalian'))->render();
        return $this->generatePDF($html, 'Laporan_Pengembalian_' . date('Y-m-d') . '.pdf');
    }

    private function generatePDF($html, $filename)
    {

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        return $dompdf->stream($filename);
    }

    // Export Excel Methods
    private function exportBukuExcel($bukus)
    {

        $filename = 'Laporan_Data_Buku_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($bukus) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Judul Buku', 'Penulis', 'Penerbit', 'Kategori', 'Tahun Terbit', 'Stok']);
            
            foreach ($bukus as $index => $buku) {
                fputcsv($file, [
                    $index + 1,
                    $buku->judul,
                    $buku->penulis,
                    $buku->penerbit,
                    $buku->kategori->nama_kategori ?? '-',
                    $buku->tahun_terbit,
                    $buku->stok
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPeminjamanExcel($peminjamen)
    {

        $filename = 'Laporan_Peminjaman_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($peminjamen) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama User', 'Judul Buku', 'Tanggal Pinjam', 'Deadline', 'Tanggal Kembali', 'Status', 'Denda']);
            
            foreach ($peminjamen as $index => $peminjaman) {
                fputcsv($file, [
                    $index + 1,
                    $peminjaman->user->name,
                    $peminjaman->buku->judul,
                    $peminjaman->tanggal_pinjam->format('d/m/Y'),
                    $peminjaman->deadline->format('d/m/Y'),
                    $peminjaman->tanggal_pengembalian ? $peminjaman->tanggal_pengembalian->format('d/m/Y') : '-',
                    ucfirst($peminjaman->status),
                    'Rp ' . number_format($peminjaman->denda, 0, ',', '.')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPengembalianExcel($pengembalian)
    {

        $filename = 'Laporan_Pengembalian_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pengembalian) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama User', 'Judul Buku', 'Tanggal Pinjam', 'Deadline', 'Tanggal Kembali', 'Keterlambatan', 'Denda']);
            
            foreach ($pengembalian as $index => $item) {
                $terlambat = 0;
                if($item->tanggal_pengembalian && $item->deadline) {
                    $terlambat = max(0, $item->tanggal_pengembalian->diffInDays($item->deadline, false) * -1);
                }
                
                fputcsv($file, [
                    $index + 1,
                    $item->user->name,
                    $item->buku->judul,
                    $item->tanggal_pinjam->format('d/m/Y'),
                    $item->deadline->format('d/m/Y'),
                    $item->tanggal_pengembalian->format('d/m/Y'),
                    $terlambat . ' hari',
                    'Rp ' . number_format($item->denda, 0, ',', '.')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
