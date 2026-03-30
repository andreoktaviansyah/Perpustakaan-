<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('Admin.Laporan.index');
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

        return view('Admin.Laporan.cetak-buku', compact('bukus'));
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

        return view('Admin.Laporan.cetak-peminjaman', compact('peminjamen'));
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

        return view('Admin.Laporan.cetak-pengembalian', compact('pengembalian'));
    }

    public function cetakUser(Request $request)
    {
        $users = User::where('role', 'user')->get();
        $format = $request->get('format', 'view');

        if ($format === 'pdf') {
            return $this->exportUserPDF($users);
        } elseif ($format === 'excel') {
            return $this->exportUserExcel($users);
        }

        return view('Admin.Laporan.cetak-user', compact('users'));
    }

    // Export PDF Methods
    private function exportBukuPDF($bukus)
    {
        $html = view('Admin.Laporan.pdf.buku', compact('bukus'))->render();
        return $this->generatePDF($html, 'Laporan_Data_Buku_' . date('Y-m-d') . '.pdf');
    }

    private function exportPeminjamanPDF($peminjamen)
    {
        $html = view('Admin.Laporan.pdf.peminjaman', compact('peminjamen'))->render();
        return $this->generatePDF($html, 'Laporan_Peminjaman_' . date('Y-m-d') . '.pdf');
    }

    private function exportPengembalianPDF($pengembalian)
    {
        $html = view('Admin.Laporan.pdf.pengembalian', compact('pengembalian'))->render();
        return $this->generatePDF($html, 'Laporan_Pengembalian_' . date('Y-m-d') . '.pdf');
    }

    private function exportUserPDF($users)
    {
        $html = view('Admin.Laporan.pdf.user', compact('users'))->render();
        return $this->generatePDF($html, 'Laporan_Data_User_' . date('Y-m-d') . '.pdf');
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
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($bukus) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, ['No', 'Status Cover', 'Judul Buku', 'Penulis', 'ISBN', 'Kategori', 'Stok']);
            
            foreach ($bukus as $index => $buku) {
                $coverStatus = $buku->cover ? 'Ada Cover' : 'Tidak Ada';
                
                fputcsv($file, [
                    $index + 1,
                    $coverStatus,
                    $buku->judul,
                    $buku->penulis,
                    $buku->isbn ?? '-',
                    $buku->kategori->nama_kategori ?? '-',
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

    private function exportUserExcel($users)
    {
        $filename = 'Laporan_Data_User_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Lengkap', 'Email', 'Tanggal Daftar', 'Status']);
            
            foreach ($users as $index => $user) {
                fputcsv($file, [
                    $index + 1,
                    $user->name,
                    $user->email,
                    $user->created_at->format('d/m/Y'),
                    $user->is_online ? 'Online' : 'Offline'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
