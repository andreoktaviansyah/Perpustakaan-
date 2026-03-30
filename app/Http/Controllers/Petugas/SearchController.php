<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (empty($query)) {
            return redirect()->back()->with('error', 'Masukkan kata kunci pencarian');
        }

        // Search Buku
        $bukus = Buku::where('judul', 'like', "%{$query}%")
            ->orWhere('penulis', 'like', "%{$query}%")
            ->orWhere('penerbit', 'like', "%{$query}%")
            ->orWhere('isbn', 'like', "%{$query}%")
            ->with('kategori')
            ->limit(10)
            ->get();

        // Search Kategori
        $kategoris = Kategori::where('nama_kategori', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        // Search Peminjaman
        $peminjamans = Peminjaman::whereHas('user', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orWhereHas('buku', function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%");
            })
            ->with(['user', 'buku'])
            ->limit(10)
            ->get();

        return view('Petugas.Search.results', compact(
            'query',
            'bukus',
            'kategoris',
            'peminjamans'
        ));
    }
}
