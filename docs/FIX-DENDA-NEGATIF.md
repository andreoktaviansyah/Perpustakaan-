# Fix: Denda Negatif pada Pengembalian

## Masalah
Denda muncul dengan nilai negatif (contoh: -1.130, -994) pada peminjaman yang dikembalikan tepat waktu atau sebelum deadline.

## Penyebab
Bug dalam perhitungan hari terlambat menggunakan `diffInDays()`:

```php
// ❌ SALAH - Menghasilkan nilai negatif
$hariTerlambat = $tanggalKembali->diffInDays($deadline);
```

Ketika `$tanggalKembali` lebih awal dari `$deadline`, `diffInDays()` menghasilkan nilai negatif, sehingga denda menjadi negatif.

## Solusi
Membalik urutan parameter dalam `diffInDays()`:

```php
// ✅ BENAR - Selalu menghasilkan nilai positif
$hariTerlambat = $deadline->diffInDays($tanggalKembali);
```

## File yang Diperbaiki

### 1. Admin PengembalianController
**File:** `app/Http/Controllers/Admin/PengembalianController.php`

**Perubahan:**
- Baris 63: Fix perhitungan denda saat proses pengembalian
- Baris 41: Fix perhitungan estimasi denda untuk tampilan

### 2. Petugas PengembalianController
**File:** `app/Http/Controllers/Petugas/PengembalianController.php`

**Perubahan:**
- Baris 68: Fix perhitungan denda saat proses pengembalian
- Baris 46: Fix perhitungan estimasi denda untuk tampilan

## Logika Perhitungan Denda yang Benar

```php
// Hitung denda jika terlambat
$tanggalKembali = Carbon::now();
$deadline = Carbon::parse($peminjaman->deadline);
$denda = 0;

if ($tanggalKembali->gt($deadline)) {
    // Hitung hari terlambat dengan urutan yang benar
    // deadline -> tanggalKembali (dari tanggal lebih awal ke lebih akhir)
    $hariTerlambat = $deadline->diffInDays($tanggalKembali);
    $denda = $hariTerlambat * 5000; // Rp 5.000 per hari
}
```

## Data yang Sudah Diperbaiki
Data peminjaman yang memiliki denda negatif sudah diupdate menjadi 0:

```php
// Update semua denda negatif menjadi 0
App\Models\Peminjaman::where('denda', '<', 0)->update(['denda' => 0]);
```

## Testing

### Skenario 1: Pengembalian Tepat Waktu
- Tanggal Pinjam: 02 Mar 2026
- Deadline: 02 Mar 2026
- Tanggal Kembali: 02 Mar 2026
- **Hasil:** Denda = Rp 0 ✅

### Skenario 2: Pengembalian Sebelum Deadline
- Tanggal Pinjam: 02 Mar 2026
- Deadline: 05 Mar 2026
- Tanggal Kembali: 03 Mar 2026
- **Hasil:** Denda = Rp 0 ✅

### Skenario 3: Pengembalian Terlambat 3 Hari
- Tanggal Pinjam: 02 Mar 2026
- Deadline: 02 Mar 2026
- Tanggal Kembali: 05 Mar 2026
- **Hasil:** Denda = Rp 15.000 (3 hari × Rp 5.000) ✅

## Catatan Penting

### Cara Kerja diffInDays()
```php
$date1 = Carbon::parse('2026-03-01');
$date2 = Carbon::parse('2026-03-05');

// Dari date1 ke date2 (positif)
$date1->diffInDays($date2); // 4 hari

// Dari date2 ke date1 (negatif jika tidak absolute)
$date2->diffInDays($date1); // -4 hari (tanpa parameter absolute)

// Dengan parameter absolute
$date2->diffInDays($date1, false); // -4 hari
$date2->diffInDays($date1, true);  // 4 hari (absolute)
```

### Best Practice
Selalu gunakan urutan dari tanggal lebih awal ke tanggal lebih akhir:
```php
$tanggalLebihAwal->diffInDays($tanggalLebihAkhir);
```

Atau gunakan parameter absolute jika urutan tidak pasti:
```php
$tanggal1->diffInDays($tanggal2, true); // Selalu positif
```

## Verifikasi
Setelah fix, pastikan:
1. ✅ Tidak ada denda negatif di database
2. ✅ Pengembalian tepat waktu menghasilkan denda Rp 0
3. ✅ Pengembalian terlambat menghitung denda dengan benar
4. ✅ Estimasi denda di halaman pengembalian benar

## Referensi
- Carbon Documentation: https://carbon.nesbot.com/docs/#api-difference
- Laravel Carbon: https://laravel.com/docs/11.x/helpers#dates
