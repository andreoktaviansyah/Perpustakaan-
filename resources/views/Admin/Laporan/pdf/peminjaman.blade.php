<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; margin: 5px 0; }
        .header h2 { font-size: 14px; margin: 5px 0; color: #0f9d8a; }
        .info { margin-bottom: 15px; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 5px; text-align: left; }
        th { background-color: #0f9d8a; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <h2>LAPORAN DATA PEMINJAMAN</h2>
    </div>
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Peminjaman:</strong> {{ $peminjamen->count() }} transaksi</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="15%">Nama User</th>
                <th width="18%">Judul Buku</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Deadline</th>
                <th width="12%">Tgl Kembali</th>
                <th width="10%">Status</th>
                <th width="12%">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamen as $index => $peminjaman)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $peminjaman->user->name }}</td>
                <td>{{ $peminjaman->buku->judul }}</td>
                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $peminjaman->deadline->format('d/m/Y') }}</td>
                <td>{{ $peminjaman->tanggal_pengembalian ? $peminjaman->tanggal_pengembalian->format('d/m/Y') : '-' }}</td>
                <td>{{ ucfirst($peminjaman->status) }}</td>
                <td>Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
