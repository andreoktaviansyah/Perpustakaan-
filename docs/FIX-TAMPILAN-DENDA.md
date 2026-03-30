# Fix: Tampilan Denda di Halaman Pengembalian

## Masalah
Kolom denda menampilkan "-" (strip) untuk pengembalian yang tidak ada denda, padahal seharusnya menampilkan "Rp 0" untuk kejelasan.

## Sebelum Fix
```
Status: Dikembalikan
Denda: -
```

## Setelah Fix
```
Status: Dikembalikan
Denda: Rp 0 (hijau untuk tidak ada denda)
Denda: Rp 15.000 (merah untuk ada denda)
```

## Perubahan

### 1. Admin Pengembalian
**File:** `resources/views/Admin/Pengembalian/index.blade.php`

**Sebelum:**
```blade
@if($item->status == 'dikembalikan' && $item->denda > 0)
    <span class="text-sm font-semibold text-red-600">
        Rp {{ number_format($item->denda, 0, ',', '.') }}
    </span>
@else
    <span class="text-sm text-gray-600">-</span>
@endif
```

**Sesudah:**
```blade
@if($item->status == 'dikembalikan')
    <span class="text-sm font-semibold {{ $item->denda > 0 ? 'text-red-600' : 'text-green-600' }}">
        Rp {{ number_format($item->denda, 0, ',', '.') }}
    </span>
@elseif(($item->status == 'dipinjam' || $item->status == 'menunggu_pengembalian') && isset($item->estimasi_denda) && $item->estimasi_denda > 0)
    <span class="text-sm font-semibold text-orange-600" title="Estimasi denda jika dikembalikan hari ini">
        ~Rp {{ number_format($item->estimasi_denda, 0, ',', '.') }}
    </span>
@else
    <span class="text-sm text-gray-600">-</span>
@endif
```

### 2. Petugas Pengembalian
**File:** `resources/views/Petugas/Pengembalian/index.blade.php`

Perubahan yang sama seperti Admin.

## Logika Tampilan Denda

### Status: Dikembalikan
- **Denda = 0:** Tampilkan "Rp 0" dengan warna hijau
- **Denda > 0:** Tampilkan "Rp X.XXX" dengan warna merah

### Status: Dipinjam / Menunggu Pengembalian
- **Ada estimasi denda:** Tampilkan "~Rp X.XXX" dengan warna orange (estimasi jika dikembalikan hari ini)
- **Tidak ada estimasi denda:** Tampilkan "-"

### Status: Pending / Ditolak
- Tampilkan "-" (tidak relevan)

## Warna Indikator

| Kondisi | Warna | Keterangan |
|---------|-------|------------|
| Denda = Rp 0 | Hijau (`text-green-600`) | Tidak ada denda, pengembalian tepat waktu |
| Denda > Rp 0 | Merah (`text-red-600`) | Ada denda karena terlambat |
| Estimasi Denda | Orange (`text-orange-600`) | Estimasi denda jika dikembalikan hari ini |
| Tidak Ada Data | Abu-abu (`text-gray-600`) | Status belum dikembalikan |

## Manfaat
1. ✅ Lebih jelas - user tahu pasti tidak ada denda (Rp 0) vs tidak ada informasi (-)
2. ✅ Visual feedback - warna hijau untuk tidak ada denda, merah untuk ada denda
3. ✅ Konsisten - semua pengembalian yang sudah diproses menampilkan nilai denda
4. ✅ Informatif - estimasi denda untuk yang belum dikembalikan

## Testing

### Skenario 1: Pengembalian Tepat Waktu
- Status: Dikembalikan
- Denda: Rp 0
- Tampilan: "Rp 0" (hijau) ✅

### Skenario 2: Pengembalian Terlambat
- Status: Dikembalikan
- Denda: Rp 15.000
- Tampilan: "Rp 15.000" (merah) ✅

### Skenario 3: Masih Dipinjam (Belum Terlambat)
- Status: Dipinjam
- Estimasi Denda: 0
- Tampilan: "-" ✅

### Skenario 4: Masih Dipinjam (Sudah Terlambat)
- Status: Dipinjam
- Estimasi Denda: Rp 10.000
- Tampilan: "~Rp 10.000" (orange) ✅

## Catatan
- Halaman User (Riwayat Pengembalian) tidak menampilkan kolom denda - ini sudah benar karena user hanya perlu tahu status pengembalian
- Estimasi denda dihitung di controller dan hanya ditampilkan untuk status "dipinjam" atau "menunggu_pengembalian"
- Tanda "~" (tilde) menunjukkan bahwa ini adalah estimasi, bukan nilai final
