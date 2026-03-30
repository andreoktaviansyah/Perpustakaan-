<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request) {
        
        $query = Buku::with('kategori');
        
        // Search functionality
        if ($request->has('q') && !empty($request->q)) {
            $search = trim($request->q);
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('penerbit', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function($q) use ($search) {
                      $q->where('nama_kategori', $search);
                  });
            });
        }
        
        // Urutkan berdasarkan created_at terlama (buku lama di atas, buku baru di bawah)
        $bukus = $query->oldest('created_at')->paginate(10)->appends(['q' => $request->q]);
        return view('Petugas.Buku.index', compact('bukus'));
    }

    public function create()
    {
    {
        }
        
        $kategoris = Kategori::all();
        return view('Petugas.Buku.create', compact('kategoris'));
    }

    public function store(Request $request) {
        
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'isbn' => 'required|string|max:255|unique:bukus,isbn',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stok' => 'required|integer',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        // Set default value for jumlah_halaman and deskripsi
        $validated['jumlah_halaman'] = 0;
        $validated['deskripsi'] = '-'; // Set default deskripsi

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($validated);

        return redirect()->route('petugas.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku) {
        
        $buku->load('kategori');
        return view('Petugas.Buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
    {
        }
        
        $kategoris = Kategori::all();
        return view('Petugas.Buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku) {
        
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'isbn' => 'required|string|max:255|unique:bukus,isbn,' . $buku->id,
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stok' => 'required|integer',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                \Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Isi model dengan data baru tanpa langsung menyimpan
        $buku->fill($validated);

        // Jika tidak ada field yang berubah, jangan lanjutkan update
        if (! $buku->isDirty()) {
            return back()
                ->withInput()
                ->with('error', 'Silakan lakukan perubahan pada salah satu data buku terlebih dahulu sebelum menyimpan.');
        }

        $buku->save();

        return redirect()->route('petugas.buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Buku $buku)
    {
        try {
            // Cek apakah buku sedang dipinjam
            if ($buku->peminjamen()->whereIn('status', ['pending', 'dipinjam'])->count() > 0) {
                return redirect()->route('petugas.buku.index')
                    ->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam!');
            }

            // Hapus cover jika ada
            if ($buku->cover) {
                \Storage::disk('public')->delete($buku->cover);
            }

            $buku->delete();
            return redirect()->route('petugas.buku.index')
                ->with('success', 'Buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('petugas.buku.index')
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }
}
