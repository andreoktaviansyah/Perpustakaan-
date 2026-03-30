<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'petugas');
        
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $petugas = $query->latest()->paginate(10);
        return view('Admin.Petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('Admin.Petugas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('petugas', 'public');
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'petugas';

        User::create($validated);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function edit(User $petuga)
    {
        return view('Admin.Petugas.edit', compact('petuga'));
    }

    public function update(Request $request, User $petuga)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $petuga->id,
            'password' => 'nullable|string|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($petuga->foto && \Storage::disk('public')->exists($petuga->foto)) {
                \Storage::disk('public')->delete($petuga->foto);
            }
            $validated['foto'] = $request->file('foto')->store('petugas', 'public');
        } else {
            unset($validated['foto']);
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $petuga->update($validated);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil diupdate!');
    }

    public function destroy(User $petuga)
    {
        $petuga->delete();

        return redirect()->route('admin.petugas.index');
    }

    public function getStatus()
    {
        $petugas = User::where('role', 'petugas')->get(['id', 'name', 'is_online', 'last_activity']);
        
        $statusData = $petugas->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'is_online' => $p->isOnline(),
                'last_activity' => $p->last_activity ? $p->last_activity->diffForHumans() : null,
            ];
        });

        return response()->json($statusData);
    }
}
