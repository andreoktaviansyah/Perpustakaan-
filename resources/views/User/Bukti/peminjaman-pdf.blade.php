<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman #{{ $peminjaman->id }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            line-height: 1.4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f0f0f0;
            padding: 20px;
        }
        
        .receipt {
            width: 80mm;
            background: white;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border: 2px solid #333;
            border-radius: 4px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .header h3 {
            font-size: 13px;
            margin-bottom: 2px;
            font-weight: bold;
        }
        
        .header .subtitle {
            font-size: 10px;
            margin: 2px 0;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        .transaction-no {
            text-align: center;
            margin: 10px 0;
        }
        
        .transaction-no .label {
            font-size: 9px;
        }
        
        .transaction-no .value {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
            font-size: 10px;
        }
        
        .info-row .label {
            flex: 0 0 45%;
        }
        
        .info-row .value {
            flex: 0 0 55%;
            text-align: right;
        }
        
        .section-title {
            font-size: 9px;
            font-weight: bold;
            margin: 8px 0 4px 0;
            text-transform: uppercase;
        }
        
        .book-title {
            font-weight: bold;
            margin: 5px 0;
            font-size: 11px;
        }
        
        .status-box {
            border: 2px dashed #3b82f6;
            padding: 10px;
            margin: 10px 0;
            text-align: center;
        }
        
        .status-box.pending {
            border-color: #f59e0b;
        }
        
        .status-box.rejected {
            border-color: #ef4444;
        }
        
        .status-icon {
            font-size: 20px;
            margin-bottom: 3px;
        }
        
        .status-text {
            font-size: 10px;
            font-weight: bold;
            margin: 3px 0;
        }
        
        .status-text.pending {
            color: #f59e0b;
        }
        
        .status-text.approved {
            color: #3b82f6;
        }
        
        .status-text.rejected {
            color: #ef4444;
        }
        
        .status-message {
            font-size: 9px;
            margin-top: 3px;
        }
        
        .rejection-info {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #ef4444;
            text-align: left;
        }
        
        .rejection-label {
            font-size: 9px;
            font-weight: bold;
            color: #ef4444;
            margin-bottom: 2px;
        }
        
        .rejection-text {
            font-size: 9px;
            color: #666;
            font-style: italic;
        }
        
        .footer {
            text-align: center;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #000;
            font-size: 9px;
        }
        
        .footer p {
            margin: 2px 0;
        }
        
        .qr-placeholder {
            width: 50px;
            height: 50px;
            border: 1px solid #ccc;
            margin: 8px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: #999;
        }
        
        .print-time {
            font-size: 8px;
            color: #666;
            margin-top: 5px;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .receipt {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <h3>PERPUSTAKAAN DIGITAL</h3>
            <div class="subtitle">Jl. Contoh No. 123</div>
            <div class="subtitle">Telp: (021) 1234567</div>
        </div>
        
        <div class="divider"></div>
        
        <div class="text-center" style="margin: 8px 0;">
            <div style="font-size: 11px; font-weight: bold;">*** BUKTI PEMINJAMAN BUKU ***</div>
        </div>
        
        <div class="divider"></div>
        
        <!-- Transaction Number -->
        <div class="transaction-no">
            <div class="label">NO. TRANSAKSI</div>
            <div class="value">#{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        
        <div class="divider"></div>
        
        <!-- Date Info -->
        <div class="info-row">
            <span class="label">Tanggal Pinjam:</span>
            <span class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Waktu:</span>
            <span class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('H:i') }} WIB</span>
        </div>
        
        <div class="divider"></div>
        
        <!-- User Info -->
        <div class="section-title">DATA PEMINJAM</div>
        <div class="info-row">
            <span class="label">Nama:</span>
            <span class="value">{{ $peminjaman->user->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Email:</span>
            <span class="value" style="font-size: 9px;">{{ $peminjaman->user->email }}</span>
        </div>
        
        <div class="divider"></div>
        
        <!-- Book Info -->
        <div class="section-title">DETAIL BUKU</div>
        <div class="book-title">{{ $peminjaman->buku->judul }}</div>
        <div class="info-row">
            <span class="label">Penulis:</span>
            <span class="value">{{ $peminjaman->buku->penulis }}</span>
        </div>
        <div class="info-row">
            <span class="label">Penerbit:</span>
            <span class="value">{{ $peminjaman->buku->penerbit }}</span>
        </div>
        <div class="info-row">
            <span class="label">Tahun Terbit:</span>
            <span class="value">{{ $peminjaman->buku->tahun_terbit }}</span>
        </div>
        
        <div class="divider"></div>
        
        <!-- Loan Period -->
        <div class="section-title">PERIODE PEMINJAMAN</div>
        <div class="info-row">
            <span class="label">Tanggal Pinjam:</span>
            <span class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Batas Kembali:</span>
            <span class="value">{{ \Carbon\Carbon::parse($peminjaman->deadline)->format('d/m/Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Durasi:</span>
            <span class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->diffInDays($peminjaman->deadline) }} hari</span>
        </div>
        
        <div class="divider"></div>
        
        <!-- Status -->
        <div class="section-title">STATUS PEMINJAMAN</div>
        @if($peminjaman->status === 'pending')
        <div class="status-box pending">
            <div class="status-icon">⏳</div>
            <div class="status-text pending">MENUNGGU</div>
            <div class="status-message">Menunggu persetujuan petugas</div>
        </div>
        @elseif($peminjaman->status === 'dipinjam')
        <div class="status-box">
            <div class="status-icon">✓</div>
            <div class="status-text approved">DISETUJUI</div>
            <div class="status-message">Harap kembalikan sebelum<br>{{ \Carbon\Carbon::parse($peminjaman->deadline)->format('d/m/Y') }}</div>
        </div>
        @elseif($peminjaman->status === 'ditolak')
        <div class="status-box rejected">
            <div class="status-icon">✗</div>
            <div class="status-text rejected">DITOLAK</div>
            <div class="status-message">Permohonan ditolak</div>
            @if($peminjaman->alasan_penolakan)
            <div class="rejection-info">
                <div class="rejection-label">Alasan:</div>
                <div class="rejection-text">{{ $peminjaman->alasan_penolakan }}</div>
            </div>
            @endif
        </div>
        @endif
        
        <div class="divider"></div>
        
        <!-- Footer -->
        <div class="footer">
            <p>Simpan bukti ini sebagai</p>
            <p>tanda peminjaman yang sah</p>
            <div class="qr-placeholder">QR Code</div>
            <p>Terima kasih atas kunjungan Anda</p>
            <p class="print-time">Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</p>
        </div>
    </div>
</body>
</html>
