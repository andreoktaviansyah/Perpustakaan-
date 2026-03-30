# Fitur Laporan - Perpustakaan Digital

## Instalasi Library

Untuk menggunakan fitur export PDF, Anda perlu menginstall library DomPDF:

```bash
composer require dompdf/dompdf
```

Jika composer sudah selesai install (proses sedang berjalan di background), Anda bisa langsung menggunakan fitur laporan.

## Fitur yang Tersedia

Fitur laporan admin sudah dilengkapi dengan 3 format export:

### 1. Cetak (Print)
- Membuka halaman preview yang bisa langsung dicetak dengan Ctrl+P
- Format HTML yang sudah dioptimasi untuk print

### 2. Export PDF
- Download laporan dalam format PDF
- Menggunakan library DomPDF
- Layout landscape untuk tabel yang lebih lebar

### 3. Export Excel (CSV)
- Download laporan dalam format CSV yang bisa dibuka di Excel
- Tidak memerlukan library tambahan
- Format yang kompatibel dengan Microsoft Excel dan Google Sheets

## Jenis Laporan

1. **Laporan Data Buku**
   - Menampilkan semua data buku perpustakaan
   - Kolom: No, Judul, Penulis, Penerbit, Kategori, Tahun, Stok

2. **Laporan Peminjaman**
   - Menampilkan semua transaksi peminjaman
   - Kolom: No, Nama User, Judul Buku, Tgl Pinjam, Deadline, Tgl Kembali, Status, Denda

3. **Laporan Pengembalian**
   - Menampilkan transaksi pengembalian yang sudah selesai
   - Kolom: No, Nama User, Judul Buku, Tgl Pinjam, Deadline, Tgl Kembali, Keterlambatan, Denda
   - Menampilkan total denda

4. **Laporan Data User**
   - Menampilkan semua anggota perpustakaan
   - Kolom: No, Nama Lengkap, Email, Tanggal Daftar, Status

## Cara Menggunakan

1. Login sebagai Admin
2. Klik menu "Laporan" di sidebar
3. Pilih jenis laporan yang ingin dicetak
4. Klik salah satu tombol:
   - **Cetak**: Preview dan print langsung
   - **PDF**: Download file PDF
   - **Excel**: Download file CSV

## File yang Dibuat

### Controller
- `app/Http/Controllers/Admin/LaporanController.php`

### Views
- `resources/views/Admin/Laporan/index.blade.php` (Halaman utama)
- `resources/views/Admin/Laporan/cetak-buku.blade.php` (Print preview buku)
- `resources/views/Admin/Laporan/cetak-peminjaman.blade.php` (Print preview peminjaman)
- `resources/views/Admin/Laporan/cetak-pengembalian.blade.php` (Print preview pengembalian)
- `resources/views/Admin/Laporan/cetak-user.blade.php` (Print preview user)
- `resources/views/Admin/Laporan/pdf/buku.blade.php` (Template PDF buku)
- `resources/views/Admin/Laporan/pdf/peminjaman.blade.php` (Template PDF peminjaman)
- `resources/views/Admin/Laporan/pdf/pengembalian.blade.php` (Template PDF pengembalian)
- `resources/views/Admin/Laporan/pdf/user.blade.php` (Template PDF user)

### Routes
Routes sudah ditambahkan di `routes/web.php`:
- GET `/admin/laporan` - Halaman utama laporan
- GET `/admin/laporan/cetak-buku?format={view|pdf|excel}` - Cetak laporan buku
- GET `/admin/laporan/cetak-peminjaman?format={view|pdf|excel}` - Cetak laporan peminjaman
- GET `/admin/laporan/cetak-pengembalian?format={view|pdf|excel}` - Cetak laporan pengembalian
- GET `/admin/laporan/cetak-user?format={view|pdf|excel}` - Cetak laporan user

## Troubleshooting

### Error: Class 'Dompdf\Dompdf' not found
Jalankan: `composer require dompdf/dompdf`

### File CSV tidak terbuka dengan benar di Excel
- Buka Excel
- Pilih File > Open
- Pilih file CSV
- Excel akan otomatis mendeteksi format

### PDF tidak ter-generate
- Pastikan library DomPDF sudah terinstall
- Cek error log di `storage/logs/laravel.log`

## Catatan

- Format Excel menggunakan CSV untuk kompatibilitas maksimal
- PDF menggunakan layout landscape untuk tabel yang lebih lebar
- Semua laporan menampilkan tanggal cetak otomatis
- File yang di-download akan memiliki nama dengan format: `Laporan_[Jenis]_[Tanggal].pdf/csv`
