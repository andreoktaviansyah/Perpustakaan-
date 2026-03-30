# 📝 Fitur Update Profil Real-time

## 🎯 Deskripsi
Ketika admin mengubah nama lengkap, email, atau foto di halaman profil, perubahan tersebut akan **otomatis ter-update di seluruh sistem** tanpa perlu logout/login ulang.

## 🔄 Cara Kerja

### 1. Update Profil
```php
// ProfilController@update()
$user->name = $request->name;
$user->email = $request->email;
$user->save();

// Refresh session dengan data terbaru
Auth::setUser($user->fresh());
```

### 2. Data Ter-update Otomatis Di:

#### ✅ Sidebar
- Foto profil
- Nama lengkap
- Role (admin/petugas/user)

#### ✅ Header Dropdown
- Foto profil
- Nama lengkap
- Role

#### ✅ Dashboard
- Statistik dengan nama admin
- Welcome message

#### ✅ Semua Halaman Admin
- Buku
- Kategori
- Petugas
- User
- Peminjaman
- Pengembalian
- Laporan
- Ulasan

## 🛠️ Implementasi Teknis

### Method `Auth::setUser()`
```php
Auth::setUser($user->fresh());
```
- `$user->fresh()` → Mengambil data terbaru dari database
- `Auth::setUser()` → Update session dengan data baru
- Semua `Auth::user()` di view akan mendapat data terbaru

### Penggunaan di View
```blade
<!-- Sidebar -->
<img src="{{ asset('storage/' . Auth::user()->foto) }}">
<p>{{ Auth::user()->name }}</p>

<!-- Header -->
<img src="{{ asset('storage/' . Auth::user()->foto) }}">
<p>{{ Auth::user()->name }}</p>
```

## 📊 Flow Diagram

```
User Update Profil
       ↓
POST /admin/profil
       ↓
ProfilController@update()
       ↓
Validasi Input
       ↓
Update Database
       ↓
Auth::setUser($user->fresh()) ← REFRESH SESSION
       ↓
Redirect ke Profil
       ↓
View Load dengan Auth::user() ← DATA TERBARU
       ↓
Sidebar, Header, Dashboard Ter-update Otomatis ✅
```

## 🎨 Contoh Skenario

### Skenario 1: Update Nama
```
1. Admin login dengan nama "Admin Lama"
2. Sidebar & Header menampilkan "Admin Lama"
3. Admin buka halaman Profil
4. Ubah nama menjadi "Admin Baru"
5. Klik "Simpan Perubahan"
6. Redirect ke halaman Profil
7. Sidebar & Header otomatis menampilkan "Admin Baru" ✅
8. Tidak perlu logout/login
```

### Skenario 2: Update Foto
```
1. Admin upload foto baru
2. Klik "Simpan Perubahan"
3. Foto di sidebar langsung berubah ✅
4. Foto di header langsung berubah ✅
5. Foto di halaman profil langsung berubah ✅
```

### Skenario 3: Update Email
```
1. Admin ubah email
2. Klik "Simpan Perubahan"
3. Email ter-update di database
4. Session ter-refresh
5. Semua halaman yang menampilkan email akan update ✅
```

## 🔐 Keamanan

### Validasi
```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email,' . $user->id,
    'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
]);
```

### Authorization
```php
if (Auth::user()->role !== 'admin') {
    abort(403, 'Unauthorized action.');
}
```

### File Upload Security
```php
// Validasi tipe file
'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'

// Hapus foto lama
if ($user->foto && Storage::disk('public')->exists($user->foto)) {
    Storage::disk('public')->delete($user->foto);
}

// Simpan foto baru dengan nama unik
$fotoPath = $request->file('foto')->store('profil', 'public');
```

## 📝 Catatan Penting

1. **Session Refresh**: `Auth::setUser($user->fresh())` adalah kunci agar data ter-update real-time
2. **No Logout Required**: User tidak perlu logout/login untuk melihat perubahan
3. **Instant Update**: Perubahan langsung terlihat setelah redirect
4. **All Pages Updated**: Semua halaman yang menggunakan `Auth::user()` akan ter-update

## 🚀 Keuntungan

✅ User Experience lebih baik (tidak perlu logout/login)
✅ Data konsisten di seluruh sistem
✅ Real-time update
✅ Mengurangi kebingungan user
✅ Lebih profesional

## 🔧 Troubleshooting

### Jika data tidak ter-update:
1. Pastikan menggunakan `Auth::user()` bukan variabel lain
2. Pastikan `Auth::setUser($user->fresh())` dipanggil setelah save
3. Clear cache: `php artisan cache:clear`
4. Clear config: `php artisan config:clear`

### Jika foto tidak muncul:
1. Pastikan storage link sudah dibuat: `php artisan storage:link`
2. Cek permission folder storage
3. Pastikan path foto benar di database
