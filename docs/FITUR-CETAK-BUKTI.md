# Fitur Cetak Bukti Peminjaman & Pengembalian

## Deskripsi
Fitur ini memungkinkan user untuk mencetak bukti peminjaman dan pengembalian buku dalam format struk yang modern dan profesional.

## Fitur Utama

### 1. Bukti Peminjaman
- Desain struk modern dengan gradient header (teal/hijau)
- Menampilkan nomor transaksi unik
- Detail peminjam (nama & email)
- Informasi lengkap buku (judul, penulis, penerbit, tahun)
- Tanggal pinjam dan batas pengembalian
- Status peminjaman (pending/approved/rejected/returned)
- QR code placeholder untuk verifikasi
- Tombol cetak langsung

### 2. Bukti Pengembalian
- Desain struk modern dengan gradient header (biru)
- Menampilkan nomor transaksi unik
- Detail peminjam (nama & email)
- Informasi lengkap buku
- Periode peminjaman (tanggal pinjam, batas kembali, lama pinjam)
- Status pengembalian (tepat waktu/terlambat)
- Informasi denda jika terlambat
- QR code placeholder untuk verifikasi
- Tombol cetak langsung

## Cara Menggunakan

### Cetak Bukti Peminjaman
1. Login sebagai user
2. Buka menu "Riwayat Peminjaman"
3. Klik icon printer (🖨️) pada baris peminjaman yang diinginkan
4. Bukti akan terbuka di tab baru
5. Klik tombol "Cetak Bukti" atau gunakan Ctrl+P

### Cetak Bukti Pengembalian
1. Login sebagai user
2. Buka menu "Riwayat Pengembalian"
3. Klik icon printer (🖨️) pada baris pengembalian yang diinginkan
4. Bukti akan terbuka di tab baru
5. Klik tombol "Cetak Bukti" atau gunakan Ctrl+P

## Desain Struk

### Ukuran
- Lebar: 80mm (ukuran standar thermal printer)
- Tinggi: Auto (menyesuaikan konten)

### Elemen Desain
- Header dengan gradient warna
- Icon SVG untuk visual yang menarik
- Border dashed untuk pemisah section
- Badge status dengan warna berbeda
- QR code placeholder untuk verifikasi
- Footer dengan ucapan terima kasih

### Warna
- Peminjaman: Teal/Hijau (#0f9d8a)
- Pengembalian: Biru (#3b82f6)
- Status Tepat Waktu: Hijau
- Status Terlambat: Merah
- Status Pending: Kuning

## File yang Terlibat

### Views
- `resources/views/User/Bukti/peminjaman.blade.php` - Template bukti peminjaman
- `resources/views/User/Bukti/pengembalian.blade.php` - Template bukti pengembalian

### Controllers
- `app/Http/Controllers/User/PeminjamanController.php` - Method `cetakBukti()`
- `app/Http/Controllers/User/PengembalianController.php` - Method `cetakBukti()`

### Routes
- `GET /user/peminjaman/{peminjaman}/cetak-bukti` - Route cetak bukti peminjaman
- `GET /user/pengembalian/{pengembalian}/cetak-bukti` - Route cetak bukti pengembalian

## Keamanan
- Hanya user yang memiliki peminjaman/pengembalian yang bisa mencetak buktinya
- Validasi kepemilikan dilakukan di controller
- Untuk pengembalian, hanya yang berstatus 'returned' yang bisa dicetak

## Teknologi
- TailwindCSS untuk styling
- SVG icons untuk visual
- Print media query untuk optimasi cetak
- Responsive design

## Pengembangan Selanjutnya
- [ ] Integrasi QR code generator
- [ ] Export ke PDF
- [ ] Email bukti otomatis
- [ ] Barcode untuk nomor transaksi
- [ ] Customizable template
- [ ] Multi-language support
