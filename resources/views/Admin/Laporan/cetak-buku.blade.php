<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 30px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #0f9d8a; padding-bottom: 20px; }
        .header h1 { font-size: 24px; color: #333; margin-bottom: 5px; }
        .header h2 { font-size: 18px; color: #0f9d8a; margin-bottom: 10px; }
        .header p { font-size: 12px; color: #666; }
        .info { margin-bottom: 20px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 12px; }
        th { background-color: #0f9d8a; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 40px; text-align: right; font-size: 12px; }
        .btn-print { background-color: #0f9d8a; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
        .btn-print:hover { background-color: #0b7f70; }
        .page-table { width: 100%; border-collapse: collapse; page-break-after: always; }
        .page-table:last-child { page-break-after: avoid; }
        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
            .page-table { page-break-after: always; }
            .page-table:last-child { page-break-after: avoid; }
            @page { 
                margin: 0;
                size: A4;
            }
            body {
                padding: 15mm 15mm;
            }
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print no-print">Cetak Laporan</button>

    @php
        $perHalaman = 10;
        $chunks = $bukus->chunk($perHalaman);
        $totalChunks = $chunks->count();
    @endphp

    @foreach($chunks as $chunkIndex => $chunk)
    <div style="{{ $chunkIndex > 0 ? 'page-break-before: always; padding-top: 15mm;' : '' }}">
        <div class="header">
            <h1>PERPUSTAKAAN DIGITAL</h1>
            <h2>LAPORAN DATA BUKU</h2>
            <p>Jl. Contoh No. 123, Kota, Provinsi | Telp: (021) 12345678</p>
        </div>

        @if($chunkIndex === 0)
        <div class="info">
            <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
            <p><strong>Total Buku:</strong> {{ $bukus->count() }} buku</p>
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Judul Buku</th>
                    <th style="width: 20%;">Penulis</th>
                    <th style="width: 15%;">Penerbit</th>
                    <th style="width: 15%;">Kategori</th>
                    <th style="width: 10%;">Tahun</th>
                    <th style="width: 10%;">Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chunk as $buku)
                <tr>
                    <td>{{ $chunkIndex * $perHalaman + $loop->index + 1 }}</td>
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

        @if($chunkIndex === $totalChunks - 1)
        <div style="margin-top: 50px; text-align: right; font-size: 12px;">
            <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
            <div style="display: inline-block; text-align: center; margin-top: 15px; min-width: 160px;">
                <p style="margin-bottom: 4px;">Mengetahui,</p>
                <canvas id="ttdCanvas" width="160" height="65" style="display:block;"></canvas>
                <p style="border-top: 1px solid #333; padding-top: 4px; font-weight: bold;">{{ Auth::user()->name }}</p>
                <p style="font-size: 11px; color: #555;">Administrator</p>
            </div>
        </div>
        @endif
    </div>
    @endforeach

<script>
window.onload = function() {
    var canvas = document.getElementById('ttdCanvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var name = "{{ Auth::user()->name }}";
    var parts = name.split(' ');
    var ttd = parts.length > 1
        ? parts[0].charAt(0).toLowerCase() + parts[parts.length-1].substring(0,3).toLowerCase()
        : name.substring(0,4).toLowerCase();
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.font = 'italic bold 50px "Segoe Script", "Brush Script MT", cursive';
    ctx.fillStyle = '#1a1a8c';
    ctx.save();
    ctx.translate(10, 52);
    ctx.rotate(-0.06);
    ctx.fillText(ttd, 0, 0);
    ctx.restore();
    // garis coretan bawah tanda tangan
    ctx.strokeStyle = '#1a1a8c';
    ctx.lineWidth = 1.5;
    ctx.lineCap = 'round';
    ctx.beginPath();
    ctx.moveTo(8, 58);
    ctx.bezierCurveTo(35, 52, 75, 62, 115, 56);
    ctx.bezierCurveTo(125, 54, 130, 57, 135, 55);
    ctx.stroke();
};
</script>
</body>
</html>