# Fitur Notifikasi Real-time Peminjaman Baru

## Deskripsi
Fitur notifikasi real-time yang menampilkan popup ketika ada pengajuan peminjaman baru dari user. Notifikasi ini muncul di semua halaman Admin dan Petugas.

## Fitur Utama
- ✅ Notifikasi popup otomatis ketika ada peminjaman baru
- ✅ Suara beep triple untuk menarik perhatian
- ✅ Menampilkan detail user dan buku yang dipinjam
- ✅ Auto-refresh halaman setelah notifikasi
- ✅ Polling setiap 1 detik untuk cek peminjaman baru
- ✅ Tersedia di semua halaman Admin dan Petugas

## Cara Kerja

### 1. Polling System
- JavaScript melakukan polling ke server setiap 1 detik
- Endpoint: `admin.peminjaman.check-new` atau `petugas.peminjaman.check-new`
- Mengecek peminjaman dengan status `pending` dan `is_notified = false`

### 2. Notifikasi Popup
Ketika ada peminjaman baru:
1. Popup muncul di pojok kanan atas
2. Suara beep triple diputar
3. Menampilkan detail peminjaman
4. Halaman auto-reload untuk update data
5. Popup muncul kembali setelah reload

### 3. Mark as Notified
- Setelah notifikasi ditampilkan, peminjaman ditandai sebagai `is_notified = true`
- Mencegah notifikasi yang sama muncul berulang kali

## File-file Terkait

### Component Files
- `resources/views/Admin/Layouts/notification.blade.php` - Component notifikasi untuk Admin
- `resources/views/Petugas/Layouts/notification.blade.php` - Component notifikasi untuk Petugas

### Controller Methods
**Admin:**
- `App\Http\Controllers\Admin\PeminjamanController::checkNew()` - Cek peminjaman baru
- `App\Http\Controllers\Admin\PeminjamanController::markNotified()` - Tandai sebagai notified

**Petugas:**
- `App\Http\Controllers\Petugas\PeminjamanController::checkNew()` - Cek peminjaman baru
- `App\Http\Controllers\Petugas\PeminjamanController::markNotified()` - Tandai sebagai notified

### Routes
**Admin:**
```php
Route::get('peminjaman/check-new', [PeminjamanController::class, 'checkNew'])
    ->name('peminjaman.check-new');
Route::post('peminjaman/mark-notified', [PeminjamanController::class, 'markNotified'])
    ->name('peminjaman.mark-notified');
```

**Petugas:**
```php
Route::get('peminjaman/check-new', [PeminjamanController::class, 'checkNew'])
    ->name('peminjaman.check-new');
Route::post('peminjaman/mark-notified', [PeminjamanController::class, 'markNotified'])
    ->name('peminjaman.mark-notified');
```

## Halaman yang Memiliki Notifikasi

### Admin (19 files)
- Dashboard
- Buku (index, create, edit, show)
- Kategori (index, create, edit)
- Petugas (index, create, edit)
- User (index, create)
- Peminjaman (index)
- Pengembalian (index)
- Laporan (index)
- Profil (index)
- Search (results)

### Petugas (14 files)
- Dashboard
- Buku (index, create, edit, show)
- Kategori (index, create, edit)
- Peminjaman (index)
- Pengembalian (index)
- Laporan (index)
- Profil (index)
- Search (results)

## Cara Menggunakan

### Menambahkan Notifikasi ke Halaman Baru
Cukup tambahkan include di akhir file blade sebelum `</body>`:

**Untuk Admin:**
```blade
@include('Admin.Layouts.notification')

</body>
</html>
```

**Untuk Petugas:**
```blade
@include('Petugas.Layouts.notification')

</body>
</html>
```

## Kustomisasi

### Mengubah Interval Polling
Edit file `notification.blade.php`, cari baris:
```javascript
setInterval(checkNewPeminjaman, 1000); // 1000 = 1 detik
```

### Mengubah Suara Notifikasi
Edit fungsi `playNotificationSound()` di file `notification.blade.php`:
```javascript
const beeps = [
    { time: 0, frequency: 800, duration: 0.15 },
    { time: 0.2, frequency: 1000, duration: 0.15 },
    { time: 0.4, frequency: 1200, duration: 0.2 }
];
```

### Mengubah Tampilan Popup
Edit HTML di dalam `<div id="notificationPopup">` di file `notification.blade.php`

## Database Schema
Kolom `is_notified` di tabel `peminjamen`:
```php
$table->boolean('is_notified')->default(false);
```

## Testing
1. Login sebagai User
2. Ajukan peminjaman buku baru
3. Login sebagai Admin/Petugas di tab/browser lain
4. Notifikasi akan muncul otomatis dalam 1 detik
5. Klik "Refresh Halaman" atau close popup

## Troubleshooting

### Notifikasi tidak muncul
- Cek apakah route sudah terdaftar di `routes/web.php`
- Cek apakah controller method `checkNew()` dan `markNotified()` ada
- Cek console browser untuk error JavaScript
- Pastikan kolom `is_notified` ada di tabel `peminjamen`

### Notifikasi muncul terus-menerus
- Cek apakah method `markNotified()` berjalan dengan benar
- Cek apakah CSRF token valid
- Cek network tab di browser untuk melihat response API

### Suara tidak keluar
- Beberapa browser memblokir autoplay audio
- User harus interact dengan halaman terlebih dahulu (klik/scroll)
- Cek volume browser dan sistem

## Catatan
- Notifikasi hanya muncul untuk peminjaman dengan status `pending`
- Setiap peminjaman hanya dinotifikasi sekali
- Polling berjalan di background selama halaman terbuka
- Auto-reload memastikan data selalu up-to-date
