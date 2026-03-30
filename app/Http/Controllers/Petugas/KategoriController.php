<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request) {
        
        $query = Kategori::withCount('bukus');
        
        // Search functionality
        if ($request->has('q') && !empty($request->q)) {
            $search = trim($request->q);
            // Cari yang dimulai dengan search term (case insensitive)
            // "Fiksi" akan match "Fiksi" dan "Fiksi Ilmiah"
            // Tapi TIDAK akan match "Non Fiksi"
            $query->whereRaw('LOWER(nama_kategori) LIKE ?', [strtolower($search) . '%']);
        }
        
        $kategoris = $query->latest()->paginate(10)->appends(['q' => $request->q]);
        return view('Petugas.Kategori.index', compact('kategoris'));
    }

    public function create()
    {
    {
        }
        
        return view('Petugas.Kategori.create');
    }

    public function store(Request $request) {
        
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi' => 'nullable|string'
        ]);

        Kategori::create($validated);

        return redirect()->route('petugas.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori)
    {
    {
        }
        
        return view('Petugas.Kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori) {
        
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string'
        ]);

        $kategori->update($validated);

        return redirect()->route('petugas.kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Kategori $kategori)
    {
        try {
            // Cek apakah kategori memiliki buku
            if ($kategori->bukus()->count() > 0) {
                return redirect()->route('petugas.kategori.index')
                    ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki buku!');
            }

            $kategori->delete();
            return redirect()->route('petugas.kategori.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('petugas.kategori.index')
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
