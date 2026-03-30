<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request) {

        $query = Buku::with('kategori');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        // Search berdasarkan judul atau penulis
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        $bukus = $query->oldest()->paginate(12);
        $kategoris = Kategori::all();

        return view('User.Katalog.index', compact('bukus', 'kategoris'));
    }

    public function show(Buku $katalog) {

        return view('User.Katalog.show', compact('katalog'));
    }

    public function checkStockUpdate()
    {
        // Ambil timestamp terakhir update buku dari database
        $lastUpdate = Buku::max('updated_at');
        
        return response()->json([
            'last_update' => $lastUpdate,
            'timestamp' => now()->timestamp
        ]);
    }
}
