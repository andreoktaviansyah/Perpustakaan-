# Fix: Deadline Peminjaman Terlalu Pendek

## Masalah
User yang baru mengajukan pengembalian sudah langsung kena denda estimasi padahal baru meminjam. Ini terjadi karena deadline peminjaman sama dengan tanggal pinjam (0 hari masa peminjaman).

**Contoh:**
- Tanggal Pinjam: 02 Mar 2026
- Deadline: 02 Mar 2026 (SAMA!)
- Estimasi Denda: ~Rp 4.885 (sudah terlambat)

## Penyebab
Validasi di `User/PeminjamanController` menggunakan `after_or_equal:tanggal_pinjam` yang membolehkan tanggal kembali SAMA dengan tanggal pinjam.

```php
// ❌ SALAH - Membolehkan deadline sama dengan tanggal pinjam
'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
```

## Solusi

### 1. Perbaiki Validasi
**File:** `app/Http/Controllers/User/PeminjamanController.php`

```php
// ✅ BENAR - Minimal 1 hari setelah tanggal pinjam
$validated = $request->validate([
    'buku_id' => 'required|exists:bukus,id',
    'jumlah' => 'required|integer|min:1|max:3',
    'tanggal_pinjam' => 'required|date|after_or_equal:today',
    'tanggal_kembali' => 'required|date|after:tanggal_pinjam', // Minimal 1 hari
]);
```

**Perubahan:**
- `tanggal_pinjam`: Ditambahkan `after_or_equal:today` agar tidak bisa memilih tanggal masa lalu
- `tanggal_kembali`: Diubah dari `after_or_equal` menjadi `after` agar minimal 1 hari setelah tanggal pinjam

### 2. Perbaiki Data yang Sudah Ada
**File:** `database/migrations/2026_03_02_233341_fix_invalid_deadline_peminjaman.php`

Migration untuk memperbaiki data peminjaman yang deadline-nya <= tanggal pinjam:

```php
DB::statement("
    UPDATE peminjamen 
    SET deadline = DATE_ADD(tanggal_pinjam, INTERVAL 7 DAY)
    WHERE deadline <= tanggal_pinjam
");
```

Semua peminjaman dengan deadline invalid akan diupdate menjadi 7 hari setelah tanggal pinjam.

## Aturan Baru

### Minimal Masa Peminjaman
- **Minimal:** 1 hari (tanggal kembali harus setelah tanggal pinjam)
- **Rekomendasi:** 3-7 hari untuk peminjaman normal
- **Maksimal:** Tidak dibatasi (bisa disesuaikan dengan kebijakan perpustakaan)

### Validasi Tanggal
1. **Tanggal Pinjam:**
   - Tidak boleh tanggal masa lalu
   - Minimal hari ini (`after_or_equal:today`)

2. **Tanggal Kembali:**
   - Harus setelah tanggal pinjam (`after:tanggal_pinjam`)
   - Minimal 1 hari setelah tanggal pinjam

## Contoh Skenario

### ❌ Sebelum Fix (SALAH)
```
Tanggal Pinjam: 02 Mar 2026
Tanggal Kembali: 02 Mar 2026 (SAMA - 0 hari)
Deadline: 02 Mar 2026
Status: Langsung terlambat!
```

### ✅ Setelah Fix (BENAR)
```
Tanggal Pinjam: 02 Mar 2026
Tanggal Kembali: 09 Mar 2026 (7 hari kemudian)
Deadline: 09 Mar 2026
Status: Masih dalam masa peminjaman
```

## Testing

### Test 1: Validasi Form Peminjaman
1. Login sebagai User
2. Pilih buku untuk dipinjam
3. Coba set tanggal kembali = tanggal pinjam
4. **Hasil:** Error validasi "The tanggal kembali field must be a date after tanggal pinjam" ✅

### Test 2: Minimal 1 Hari
1. Set tanggal pinjam: 02 Mar 2026
2. Set tanggal kembali: 03 Mar 2026 (1 hari kemudian)
3. **Hasil:** Berhasil, tidak ada error ✅

### Test 3: Data Lama Sudah Diperbaiki
1. Cek peminjaman lama yang deadline-nya sama dengan tanggal pinjam
2. **Hasil:** Deadline sudah diupdate menjadi +7 hari ✅

## Dampak

### Untuk User
- Tidak bisa lagi membuat peminjaman dengan masa 0 hari
- Minimal harus meminjam 1 hari
- Lebih realistis untuk peminjaman buku

### Untuk Admin/Petugas
- Tidak ada lagi peminjaman yang langsung terlambat
- Estimasi denda lebih akurat
- Data peminjaman lebih valid

## Catatan Tambahan

### Jika Ingin Mengubah Minimal Masa Peminjaman
Misalnya ingin minimal 3 hari:

```php
'tanggal_kembali' => [
    'required',
    'date',
    'after:tanggal_pinjam',
    function ($attribute, $value, $fail) use ($request) {
        $tanggalPinjam = Carbon::parse($request->tanggal_pinjam);
        $tanggalKembali = Carbon::parse($value);
        $diff = $tanggalPinjam->diffInDays($tanggalKembali);
        
        if ($diff < 3) {
            $fail('Minimal masa peminjaman adalah 3 hari.');
        }
    },
],
```

### Jika Ingin Maksimal Masa Peminjaman
Misalnya maksimal 14 hari:

```php
'tanggal_kembali' => [
    'required',
    'date',
    'after:tanggal_pinjam',
    'before_or_equal:' . Carbon::parse($request->tanggal_pinjam)->addDays(14)->format('Y-m-d')
],
```

## Referensi
- Laravel Validation: https://laravel.com/docs/11.x/validation#rule-after
- Carbon Date Manipulation: https://carbon.nesbot.com/docs/
