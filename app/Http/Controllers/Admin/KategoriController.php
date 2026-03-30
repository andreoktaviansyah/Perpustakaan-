<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
    {
        }
        
        $query = Kategori::withCount('bukus');
        
        if ($request->has('q') && !empty($request->q)) {
            $search = trim($request->q);
            $query->whereRaw('LOWER(nama_kategori) LIKE ?', [strtolower($search) . '%']);
        }
        
        $kategoris = $query->latest()->paginate(10)->appends(['q' => $request->q]);
        return view('Admin.Kategori.index', compact('kategoris'));
    }

    public function create()
    {
    {
        }
        
        return view('Admin.Kategori.create');
    }

    public function store(Request $request)
    {
    {
        }
        
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi' => 'nullable|string'
        ]);

        Kategori::create($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori)
    {
    {
        }
        
        return view('Admin.Kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
    {
        }
        
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string'
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Kategori $kategori)
    {
    {
        }
        
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
