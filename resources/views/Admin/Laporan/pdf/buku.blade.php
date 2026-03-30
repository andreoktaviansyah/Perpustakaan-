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
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 10px; vertical-align: middle; }
        th { background-color: #0f9d8a; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .cover-img { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; display: block; margin: 0 auto; }
        .no-cover { width: 60px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; color: white; font-size: 9px; text-align: center; margin: 0 auto; }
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
                <th width="12%">Cover</th>
                <th width="23%">Judul</th>
                <th width="15%">Penulis</th>
                <th width="12%">ISBN</th>
                <th width="15%">Kategori</th>
                <th width="8%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukus as $index => $buku)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @if($buku->cover && file_exists(public_path('storage/' . $buku->cover)))
                        @php
                            $imagePath = public_path('storage/' . $buku->cover);
                            $imageData = base64_encode(file_get_contents($imagePath));
                            $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
                            $imageSrc = 'data:image/' . $imageType . ';base64,' . $imageData;
                        @endphp
                        <img src="{{ $imageSrc }}" class="cover-img" alt="Cover">
                    @else
                        <div class="no-cover">No Cover</div>
                    @endif
                </td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->isbn ?? '-' }}</td>
                <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
                <td style="text-align: center;">{{ $buku->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
