# Fitur Toggle Status User

## Deskripsi
Fitur ini memungkinkan Admin untuk mengaktifkan atau menonaktifkan akun user. User yang dinonaktifkan tidak akan bisa login ke sistem.

## Cara Penggunaan

### Untuk Admin:
1. Login sebagai Admin
2. Buka menu **Kelola User** dari sidebar
3. Pada tabel daftar user, terdapat kolom **Status** yang menampilkan:
   - Badge hijau "Aktif" untuk user yang aktif
   - Badge merah "Nonaktif" untuk user yang dinonaktifkan
4. Pada kolom **Aksi**, klik tombol:
   - Tombol **X** (orange) untuk menonaktifkan user yang aktif
   - Tombol **✓** (hijau) untuk mengaktifkan user yang nonaktif
5. Sistem akan menampilkan notifikasi sukses setelah status berhasil diubah

### Untuk User:
- User yang dinonaktifkan tidak akan bisa login
- Saat mencoba login, akan muncul pesan error: "Akun Anda telah dinonaktifkan. Silakan hubungi administrator."
- User harus menghubungi administrator untuk mengaktifkan kembali akunnya

## Fitur Teknis

### Controller
- **Method**: `toggleStatus()` di `UserController`
- **Route**: `POST /admin/user/{user}/toggle-status`
- **Fungsi**: Mengubah status `is_active` user (true/false)

### Database
- **Kolom**: `is_active` (boolean) di tabel `users`
- **Default**: `true` (aktif)

### Validasi Login
- Sistem akan mengecek status `is_active` saat user login
- Jika `is_active = false`, login akan ditolak dan user akan logout otomatis

## Catatan
- Hanya Admin yang bisa mengaktifkan/menonaktifkan user
- User baru yang register akan otomatis aktif
- Status aktif/nonaktif tidak mempengaruhi data user yang sudah ada di database
