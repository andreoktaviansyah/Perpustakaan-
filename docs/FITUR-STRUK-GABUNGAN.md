# Fitur Struk Bukti Gabungan

## Deskripsi
Struk bukti peminjaman dan pengembalian kini menggunakan 1 file view yang sama (`struk.blade.php`) dengan tampilan yang dinamis berdasarkan status transaksi.

## File yang Diubah

### View
- ✅ **BARU**: `resources/views/User/Bukti/struk.blade.php` - View gabungan untuk peminjaman & pengembalian
- ❌ **DIHAPUS**: `resources/views/User/Bukti/peminjaman.blade.php`
- ❌ **DIHAPUS**: `resources/views/User/Bukti/pengembalian.blade.php`

### Controller
- `app/Http/Controllers/User/PeminjamanController.php` - Method `cetakBukti()` diupdate
- `app/Http/Controllers/User/PengembalianController.php` - Method `cetakBukti()` diupdate

## Fitur Struk

### 🎨 Desain Dinamis
Struk akan otomatis menyesuaikan tampilan berdasarkan status:

#### Bukti Peminjaman (status != 'dikembalikan')
- Header: Gradient ungu-indigo
- Icon: Buku
- Badge: Ungu
- Menampilkan: Tanggal pinjam, batas kembali, status peminjaman

#### Bukti Pengembalian (status == 'dikembalikan')
- Header: Gradient hijau-emerald
- Icon: Checkmark
- Badge: Hijau
- Menampilkan: Tanggal kembali, periode peminjaman, status pengembalian (tepat waktu/terlambat)

### 📋 Informasi yang Ditampilkan
1. **Nomor Transaksi** - Format: #000001
2. **Informasi Transaksi** - Tanggal & waktu
3. **Data Peminjam** - Nama & email
4. **Detail Buku** - Judul, penulis, penerbit, tahun terbit
5. **Status** - Dengan badge berwarna
6. **QR Code** - Placeholder untuk verifikasi
7. **Denda** - Jika terlambat mengembalikan

### 🎨 Fitur UI/UX
- Font monospace (Courier New) untuk kesan struk kasir
- Garis pemisah dashed & dotted
- Color coding berdasarkan jenis transaksi
- Gradient background & shadow
- Hover effect pada tombol
- Print-friendly design
- Responsive layout (80mm width)

### 🖨️ Tombol Aksi
1. **Cetak Struk** - Print langsung
2. **Download PDF** - Simpan sebagai PDF
3. **Tutup** - Tutup window

## Cara Penggunaan

### Dari Halaman Peminjaman
```php
route('user.peminjaman.cetak-bukti', $peminjaman->id)
```

### Dari Halaman Pengembalian
```php
route('user.pengembalian.cetak-bukti', $pengembalian->id)
```

Kedua route akan menggunakan view yang sama (`struk.blade.php`) dan otomatis menyesuaikan tampilan.

## Keuntungan

✅ **Efisien** - Hanya 1 file view untuk 2 jenis struk
✅ **Konsisten** - Desain yang seragam
✅ **Mudah Maintenance** - Update 1 file untuk kedua jenis
✅ **Dinamis** - Otomatis menyesuaikan berdasarkan status
✅ **Modern** - Tampilan struk perpustakaan yang profesional
