# Fitur Sistem Penalty Points

## Deskripsi
Sistem penalty points menggantikan denda uang untuk keterlambatan pengembalian buku. Sistem ini lebih ringan dan mendidik tanpa memberatkan user secara finansial.

## Cara Kerja

### 1. Perhitungan Penalty
- **1 poin penalty = 1 hari keterlambatan**
- Penalty dihitung otomatis saat petugas/admin memproses pengembalian
- Penalty ditambahkan ke akun user secara otomatis

### 2. Tingkat Penalty & Konsekuensi

#### Level 1: 0-3 Poin (Aman)
- Status: Normal
- Limit peminjaman: 3 buku
- Durasi peminjaman: 7 hari
- Tidak ada pembatasan

#### Level 2: 4-6 Poin (Peringatan)
- Status: Peringatan
- Limit peminjaman: 2 buku (dikurangi)
- Durasi peminjaman: 5 hari (dikurangi)
- Pesan: "Perhatian: Anda memiliki beberapa keterlambatan. Harap kembalikan buku tepat waktu."

#### Level 3: 7-9 Poin (Peringatan Keras)
- Status: Peringatan Keras
- Limit peminjaman: 1 buku (sangat dibatasi)
- Durasi peminjaman: 3 hari (sangat dibatasi)
- Pesan: "Peringatan: Poin penalty Anda tinggi. Kembalikan buku tepat waktu untuk menghindari suspend."

#### Level 4: 10+ Poin (Suspend)
- Status: Akun Disuspend
- Tidak bisa meminjam buku sama sekali
- Pesan: "Akun Anda disuspend karena terlalu banyak keterlambatan. Hubungi petugas untuk reset poin."

### 3. Reset Penalty
- Hanya admin/petugas yang bisa reset penalty
- Reset akan mengembalikan:
  - Penalty points ke 0
  - Limit peminjaman ke 3 buku
  - Durasi peminjaman ke 7 hari
- Timestamp reset dicatat untuk tracking

## Implementasi Teknis

### Database
Kolom baru di tabel `users`:
- `penalty_points` (integer, default: 0) - Total poin penalty
- `max_borrow_limit` (integer, default: 3) - Batas jumlah buku yang bisa dipinjam
- `max_borrow_days` (integer, default: 7) - Durasi maksimal peminjaman
- `penalty_reset_at` (timestamp, nullable) - Waktu terakhir penalty direset

### Model User
Method baru:
- `canBorrow()` - Cek apakah user bisa pinjam buku
- `getPenaltyStatusMessage()` - Dapatkan pesan status penalty
- `addPenalty($days)` - Tambah penalty dan update limit
- `resetPenalty()` - Reset penalty (admin/petugas only)

### Controller
- `Admin\PengembalianController::process()` - Update untuk menambah penalty
- `Petugas\PengembalianController::process()` - Update untuk menambah penalty
- `User\PeminjamanController::store()` - Validasi penalty sebelum pinjam
- `Admin\UserController::resetPenalty()` - Reset penalty user

### Routes
- `POST /admin/user/{user}/reset-penalty` - Reset penalty user

## Tampilan UI

### Dashboard User
- Alert box menampilkan status penalty
- Warna berbeda sesuai level (hijau/kuning/orange/merah)
- Info: poin penalty, limit peminjaman, durasi

### Halaman User Management (Admin)
- Kolom "Penalty" di tabel user
- Badge warna sesuai level penalty
- Tombol "Reset" untuk reset penalty
- Hanya tampil untuk role "user"

### Halaman Pengembalian
- Kolom "Penalty" menggantikan "Denda"
- Tampilkan poin penalty yang didapat
- Estimasi penalty untuk yang belum dikembalikan

## Keuntungan Sistem Ini

1. **Tidak Memberatkan Finansial**
   - Tidak ada biaya uang
   - Cocok untuk pelajar/mahasiswa

2. **Mendidik**
   - User belajar disiplin tanpa tekanan finansial
   - Konsekuensi bertahap dan jelas

3. **Fleksibel**
   - Admin bisa reset penalty jika ada alasan valid
   - Sistem bertahap memberikan kesempatan perbaikan

4. **Transparan**
   - User selalu tahu status penalty mereka
   - Konsekuensi jelas di setiap level

## Migrasi dari Sistem Denda

1. Jalankan migration: `php artisan migrate`
2. Kolom `denda` di tabel `peminjamen` tetap ada (untuk histori)
3. Sistem baru tidak lagi mengisi kolom `denda`
4. View diupdate untuk menampilkan penalty points

## Testing

### Skenario Test:
1. User pinjam buku
2. Lewati deadline beberapa hari
3. Petugas proses pengembalian
4. Cek penalty points bertambah
5. Cek limit peminjaman berkurang (jika penalty tinggi)
6. Coba pinjam lagi (harus sesuai limit baru)
7. Admin reset penalty
8. Cek semua kembali normal

## Catatan
- Sistem ini lebih cocok untuk perpustakaan sekolah/kampus
- Jika ingin kembali ke sistem denda, tinggal revert perubahan di controller
- Kolom `denda` tidak dihapus untuk backward compatibility
