# Fitur Notifikasi Pop-up Peminjaman Baru

## Deskripsi
Fitur ini menampilkan notifikasi pop-up otomatis di dashboard Admin dan Petugas ketika ada user yang mengajukan peminjaman buku baru dengan **response time maksimal 1 detik!**

## Cara Kerja

### 1. Database
- Menambahkan kolom `is_notified` pada tabel `peminjamen` untuk tracking notifikasi yang sudah ditampilkan
- Default value: `false`

### 2. Backend (API Endpoints)

#### Admin Routes:
- `GET /admin/peminjaman/check-new` - Cek peminjaman baru yang belum dinotifikasi
- `POST /admin/peminjaman/mark-notified` - Tandai peminjaman sudah dinotifikasi

#### Petugas Routes:
- `GET /petugas/peminjaman/check-new` - Cek peminjaman baru yang belum dinotifikasi
- `POST /petugas/peminjaman/mark-notified` - Tandai peminjaman sudah dinotifikasi

### 3. Frontend (JavaScript)

#### Fitur:
- **Auto-check**: Sistem otomatis mengecek peminjaman baru setiap 1 DETIK (SUPER CEPAT!)
- **Pop-up Notification**: Muncul di pojok kanan atas dengan animasi smooth
- **Sound Alert**: Bunyi notifikasi saat ada peminjaman baru
- **Detail Info**: Menampilkan nama user, judul buku, dan waktu pengajuan
- **Quick Action**: Tombol refresh halaman untuk melihat data terbaru
- **Multi-page Support**: Notifikasi muncul di Dashboard, Kelola Peminjaman Admin & Petugas
- **Fast Response**: Maksimal 1 detik setelah user klik "Pinjam Sekarang", notifikasi sudah muncul!

#### Komponen Pop-up:
- Header dengan icon dan jumlah pengajuan baru
- List detail peminjaman (user, buku, waktu)
- Tombol "Lihat Semua Peminjaman"
- Tombol close (X)

## Cara Menggunakan

### Untuk Testing:
1. Login sebagai User
2. Ajukan peminjaman buku baru (klik "Pinjam Sekarang")
3. Login sebagai Admin atau Petugas di tab/browser lain
4. Buka dashboard Admin/Petugas ATAU halaman Kelola Peminjaman
5. Pop-up notifikasi akan muncul otomatis dalam MAKSIMAL 1 DETIK! ⚡

### Behavior:
- Notifikasi hanya muncul sekali per session
- Setelah ditutup, notifikasi tidak akan muncul lagi sampai ada peminjaman baru
- Status `is_notified` akan di-update ke database setelah notifikasi ditampilkan
- Notifikasi muncul di:
  - Dashboard Admin
  - Dashboard Petugas
  - Halaman Kelola Peminjaman Admin
  - Halaman Kelola Peminjaman Petugas

## File yang Dimodifikasi

### Migration:
- `database/migrations/2026_03_01_100000_add_is_notified_to_peminjamen_table.php`

### Models:
- `app/Models/Peminjaman.php` - Tambah field `is_notified` di fillable

### Controllers:
- `app/Http/Controllers/Admin/PeminjamanController.php` - Method `checkNew()` dan `markNotified()`
- `app/Http/Controllers/Petugas/PeminjamanController.php` - Method `checkNew()` dan `markNotified()`

### Routes:
- `routes/web.php` - Tambah route API untuk check dan mark notified

### Views:
- `resources/views/Admin/Dashboard/dashboard.blade.php` - Tambah pop-up dan JavaScript (interval 3 detik)
- `resources/views/Petugas/Dashboard/dashboard.blade.php` - Tambah pop-up dan JavaScript (interval 3 detik)
- `resources/views/Admin/Peminjaman/index.blade.php` - Tambah pop-up dan JavaScript (interval 3 detik)
- `resources/views/Petugas/Peminjaman/index.blade.php` - Tambah pop-up dan JavaScript (interval 3 detik)

## Customization

### Mengubah Interval Check:
```javascript
// Di bagian bawah script, ubah angka 1000 (1 detik)
setInterval(checkNewPeminjaman, 1000);  // 1 detik (default - SUPER CEPAT!)
setInterval(checkNewPeminjaman, 2000);  // 2 detik
setInterval(checkNewPeminjaman, 3000);  // 3 detik
setInterval(checkNewPeminjaman, 500);   // 0.5 detik (TIDAK DISARANKAN - terlalu banyak request!)
```

**Catatan:** Interval 1 detik sudah sangat cepat dan optimal. Jangan gunakan interval lebih kecil karena akan membebani server.

### Menonaktifkan Sound:
Hapus atau comment baris ini di function `showNotification()`:
```javascript
// playNotificationSound();
```

### Mengubah Posisi Pop-up:
Ubah class di `<div id="notificationPopup">`:
```html
<!-- Pojok kanan atas (default) -->
class="... top-20 right-8 ..."

<!-- Pojok kiri atas -->
class="... top-20 left-8 ..."

<!-- Pojok kanan bawah -->
class="... bottom-8 right-8 ..."
```

## Troubleshooting

### Notifikasi tidak muncul:
1. Cek console browser untuk error JavaScript
2. Pastikan route API sudah terdaftar: `php artisan route:list | grep peminjaman`
3. Cek apakah ada peminjaman dengan status `pending` dan `is_notified = false`

### Notifikasi muncul terus-menerus:
1. Cek apakah `markNotified()` berhasil update database
2. Pastikan CSRF token valid
3. Clear browser cache

### Sound tidak keluar:
1. Pastikan browser mengizinkan autoplay audio
2. Cek volume browser dan sistem
3. Beberapa browser memblokir audio tanpa user interaction
