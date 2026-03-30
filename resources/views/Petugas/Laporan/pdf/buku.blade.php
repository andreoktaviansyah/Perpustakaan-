<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; margin: 5px 0; }
        .header h2 { font-size: 14px; margin: 5px 0; color: #0f9d8a; }
        .info { margin-bottom: 15px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #0f9d8a; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <h2>LAPORAN DATA BUKU</h2>
    </div>
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Buku:</strong> {{ $bukus->count() }} buku</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Judul Buku</th>
                <th width="20%">Penulis</th>
                <th width="15%">Penerbit</th>
                <th width="15%">Kategori</th>
                <th width="10%">Tahun</th>
                <th width="10%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukus as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->penerbit }}</td>
                <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $buku->tahun_terbit }}</td>
                <td>{{ $buku->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
