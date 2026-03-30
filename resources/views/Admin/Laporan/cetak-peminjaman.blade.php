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
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #0f9d8a; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 40px; text-align: right; font-size: 12px; }
        .status { padding: 3px 8px; border-radius: 3px; font-size: 10px; font-weight: bold; }
        .status-dipinjam { background-color: #dbeafe; color: #1e40af; }
        .status-dikembalikan { background-color: #dcfce7; color: #166534; }
        .status-ditolak { background-color: #fee2e2; color: #991b1b; }
        .btn-print { background-color: #0f9d8a; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
        .btn-print:hover { background-color: #0b7f70; }
        @media print {
            .no-print { display: none; }
            @page { margin: 0; size: A4; }
            body { padding: 15mm 15mm; }
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print no-print">Cetak Laporan</button>

    @php
        $perHalaman = 10;
        $chunks = $peminjamen->chunk($perHalaman);
        $totalChunks = $chunks->count();
    @endphp

    @foreach($chunks as $chunkIndex => $chunk)
    <div style="{{ $chunkIndex > 0 ? 'page-break-before: always; padding-top: 15mm;' : '' }}">
        <div class="header">
            <h1>PERPUSTAKAAN DIGITAL</h1>
            <h2>LAPORAN DATA PEMINJAMAN</h2>
            <p>Jl. Contoh No. 123, Kota, Provinsi | Telp: (021) 12345678</p>
        </div>

        @if($chunkIndex === 0)
        <div class="info">
            <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
            <p><strong>Total Peminjaman:</strong> {{ $peminjamen->count() }} transaksi</p>
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 15%;">Nama User</th>
                    <th style="width: 18%;">Judul Buku</th>
                    <th style="width: 12%;">Tgl Pinjam</th>
                    <th style="width: 12%;">Deadline</th>
                    <th style="width: 12%;">Tgl Kembali</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chunk as $peminjaman)
                <tr>
                    <td>{{ $chunkIndex * $perHalaman + $loop->index + 1 }}</td>
                    <td>{{ $peminjaman->user->name }}</td>
                    <td>{{ $peminjaman->buku->judul }}</td>
                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $peminjaman->deadline->format('d/m/Y') }}</td>
                    <td>{{ $peminjaman->tanggal_pengembalian ? $peminjaman->tanggal_pengembalian->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($peminjaman->status == 'dipinjam')
                        <span class="status status-dipinjam">Dipinjam</span>
                        @elseif($peminjaman->status == 'dikembalikan')
                        <span class="status status-dikembalikan">Dikembalikan</span>
                        @else
                        <span class="status status-ditolak">Ditolak</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</td>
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
