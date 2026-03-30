<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfilController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
        }

        $admin = Auth::user();
        $petugas = User::where('role', 'petugas')->get();
        return view('Admin.Profil.index', compact('admin', 'petugas'));
    }

    public function update(Request $request)
    {
        // Pastikan hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
        }

        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto if exists
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $fotoPath = $request->file('foto')->store('profil', 'public');
            $user->foto = $fotoPath;
        }

        $user->save();

        // Refresh user data in session
        Auth::setUser($user->fresh());

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil berhasil diperbarui! Perubahan akan terlihat di seluruh sistem.');
    }

    public function updatePassword(Request $request)
    {
        // Pastikan hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
        }

        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        // Validasi password saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Password berhasil diperbarui!');
    }

    public function updatePetugas(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
        }

        $petugas = User::where('role', 'petugas')->findOrFail($id);

        // Jika hanya update password
        if ($request->input('only_password')) {
            $request->validate([
                'password' => 'nullable|min:6|confirmed',
            ]);
            if ($request->filled('password')) {
                $petugas->password = Hash::make($request->password);
                $petugas->save();
            }
            return redirect()->route('admin.profil.index')->with('success', 'Password petugas berhasil diperbarui!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $petugas->id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $petugas->name = $request->name;
        $petugas->email = $request->email;

        if ($request->hasFile('foto')) {
            if ($petugas->foto && Storage::disk('public')->exists($petugas->foto)) {
                Storage::disk('public')->delete($petugas->foto);
            }
            $fotoPath = $request->file('foto')->store('profil', 'public');
            $petugas->foto = $fotoPath;
        }

        $petugas->save();

        return redirect()->route('admin.profil.index')->with('success', 'Data petugas berhasil diperbarui!');
    }
}
