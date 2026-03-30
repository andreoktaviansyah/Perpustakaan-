<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengembalian</title>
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
        <h2>LAPORAN DATA PENGEMBALIAN</h2>
    </div>
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Pengembalian:</strong> {{ $pengembalian->count() }} transaksi</p>
        <p><strong>Total Denda:</strong> Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Nama User</th>
                <th width="20%">Judul Buku</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Deadline</th>
                <th width="12%">Tgl Kembali</th>
                <th width="10%">Terlambat</th>
                <th width="14%">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengembalian as $index => $item)
            @php
                $terlambat = 0;
                if($item->tanggal_pengembalian && $item->deadline) {
                    $terlambat = max(0, $item->tanggal_pengembalian->diffInDays($item->deadline, false) * -1);
                }
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->buku->judul }}</td>
                <td>{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $item->deadline->format('d/m/Y') }}</td>
                <td>{{ $item->tanggal_pengembalian->format('d/m/Y') }}</td>
                <td>{{ $terlambat }} hari</td>
                <td>Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
