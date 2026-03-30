<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
    {
        }
        
        $query = Ulasan::with(['user', 'buku']);
        
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('buku', function($query) use ($search) {
                    $query->where('judul', 'like', "%{$search}%");
                })
                ->orWhere('ulasan', 'like', "%{$search}%");
            });
        }
        
        $ulasans = $query->latest()->paginate(10);
        return view('Admin.Ulasan.index', compact('ulasans'));
    }

    public function destroy($id)
    {
    {
        }
        
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        return redirect()->route('admin.ulasan.index')
            ->with('success', 'Ulasan berhasil dihapus!');
    }
}
