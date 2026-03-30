<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Peminjaman;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (empty($query)) {
            return redirect()->back()->with('error', 'Masukkan kata kunci pencarian');
        }

        // Search Buku (Katalog)
        $bukus = Buku::where('judul', 'like', "%{$query}%")
            ->orWhere('penulis', 'like', "%{$query}%")
            ->orWhere('penerbit', 'like', "%{$query}%")
            ->orWhere('isbn', 'like', "%{$query}%")
            ->with('kategori')
            ->limit(10)
            ->get();

        // Search Peminjaman User (hanya milik user yang login)
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->whereHas('buku', function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%");
            })
            ->with('buku')
            ->limit(10)
            ->get();

        // Search Pengembalian User (hanya milik user yang login)
        $pengembalians = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dikembalikan')
            ->whereHas('buku', function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%");
            })
            ->with('buku')
            ->limit(10)
            ->get();

        return view('User.Search.results', compact(
            'query',
            'bukus',
            'peminjamans',
            'pengembalians'
        ));
    }
}
