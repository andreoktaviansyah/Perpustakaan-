<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengembalian #{{ $peminjaman->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .receipt-container {
            background: white;
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .receipt-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 30px 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .receipt-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        }
        
        .success-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            position: relative;
            animation: scaleIn 0.5s ease-out;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .success-icon svg {
            width: 40px;
            height: 40px;
            color: white;
        }
        
        .receipt-header h1 {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
        }
        
        .receipt-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            font-weight: 500;
            position: relative;
        }
        
        .receipt-body {
            padding: 25px;
        }
        
        .transaction-number {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px dashed #e5e7eb;
            margin-bottom: 20px;
        }
        
        .transaction-number .label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        
        .transaction-number .value {
            font-size: 28px;
            font-weight: 800;
            color: #10b981;
            letter-spacing: 2px;
        }
        
        .info-section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .section-title::before {
            content: '';
            width: 4px;
            height: 14px;
            background: #10b981;
            margin-right: 8px;
            border-radius: 2px;
        }
        
        .info-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 15px;
            border-left: 4px solid #10b981;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        .info-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }
        
        .book-card {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-radius: 12px;
            padding: 18px;
            border: 2px solid #10b981;
        }
        
        .book-title {
            font-size: 16px;
            font-weight: 700;
            color: #065f46;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .book-details {
            display: grid;
            gap: 6px;
        }
        
        .book-detail-item {
            display: flex;
            font-size: 12px;
        }
        
        .book-detail-label {
            color: #047857;
            min-width: 70px;
            font-weight: 500;
        }
        
        .book-detail-value {
            color: #064e3b;
            font-weight: 600;
        }
        
        .timeline-card {
            background: #f0fdf4;
            border-radius: 12px;
            padding: 18px;
            border: 2px solid #86efac;
        }
        
        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            font-size: 13px;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-icon {
            width: 32px;
            height: 32px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .timeline-icon svg {
            width: 16px;
            height: 16px;
            color: white;
        }
        
        .timeline-content {
            flex: 1;
        }
        
        .timeline-label {
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 2px;
        }
        
        .timeline-value {
            color: #1f2937;
            font-weight: 600;
        }
        
        .status-card {
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            text-align: center;
        }
        
        .status-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 2px solid #10b981;
        }
        
        .status-late {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 2px solid #ef4444;
        }
        
        .status-icon-large {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .icon-success {
            background: #10b981;
        }
        
        .icon-late {
            background: #ef4444;
        }
        
        .status-icon-large svg {
            width: 32px;
            height: 32px;
            color: white;
        }
        
        .status-badge-large {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }
        
        .badge-success {
            background: #10b981;
            color: white;
        }
        
        .badge-late {
            background: #ef4444;
            color: white;
        }
        
        .status-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .status-message {
            font-size: 13px;
            line-height: 1.6;
            font-weight: 500;
        }
        
        .text-green { color: #065f46; }
        .text-red { color: #991b1b; }
        
        .penalty-box {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            border: 2px dashed #ef4444;
        }
        
        .penalty-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .penalty-label {
            font-size: 12px;
            color: #991b1b;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .penalty-amount {
            font-size: 24px;
            font-weight: 800;
            color: #dc2626;
        }
        
        .penalty-detail {
            font-size: 11px;
            color: #7f1d1d;
            text-align: left;
        }
        
        .receipt-footer {
            text-align: center;
            padding: 25px;
            background: #f9fafb;
            border-top: 2px dashed #e5e7eb;
        }
        
        .footer-text {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
            line-height: 1.6;
        }
        
        .footer-highlight {
            font-weight: 600;
            color: #10b981;
        }
        
        .print-date {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .receipt-container {
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                </svg>
            </div>
            <h1>PENGEMBALIAN BERHASIL</h1>
            <p>Bukti Pengembalian Buku</p>
        </div>

        <!-- Body -->
        <div class="receipt-body">
            <!-- Transaction Number -->
            <div class="transaction-number">
                <div class="label">No. Transaksi</div>
                <div class="value">#{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>

            <!-- User Info -->
            <div class="info-section">
                <div class="section-title">Informasi Peminjam</div>
                <div class="info-card">
                    <div class="info-row">
                        <span class="info-label">Nama</span>
                        <span class="info-value">{{ $peminjaman->user->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $peminjaman->user->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Book Info -->
            <div class="info-section">
                <div class="section-title">Detail Buku</div>
                <div class="book-card">
                    <div class="book-title">{{ $peminjaman->buku->judul }}</div>
                    <div class="book-details">
                        <div class="book-detail-item">
                            <span class="book-detail-label">Penulis</span>
                            <span class="book-detail-value">{{ $peminjaman->buku->penulis }}</span>
                        </div>
                        <div class="book-detail-item">
                            <span class="book-detail-label">Penerbit</span>
                            <span class="book-detail-value">{{ $peminjaman->buku->penerbit }}</span>
                        </div>
                        <div class="book-detail-item">
                            <span class="book-detail-label">Tahun</span>
                            <span class="book-detail-value">{{ $peminjaman->buku->tahun_terbit }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="info-section">
                <div class="section-title">Timeline Peminjaman</div>
                <div class="timeline-card">
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/>
                            </svg>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-label">Tanggal Pinjam</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                            </svg>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-label">Batas Kembali</div>
                            <div class="timeline-value">{{ \Carbon\Carbon::parse($peminjaman->deadline)->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                            </svg>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-label">Tanggal Kembali</div>
                            <div class="timeline-value">{{ $peminjaman->tanggal_pengembalian ? \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y, H:i') : \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status -->
            @php
                $deadline = \Carbon\Carbon::parse($peminjaman->deadline);
                $tanggalDikembalikan = $peminjaman->tanggal_pengembalian ? \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian) : now();
                $terlambat = $tanggalDikembalikan->gt($deadline);
                $hariTerlambat = $terlambat ? $deadline->diffInDays($tanggalDikembalikan) : 0;
            @endphp

            @if($terlambat)
            <div class="status-card status-late">
                <div class="status-icon-large icon-late">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm-1-5h2v2h-2zm0-8h2v6h-2z"/>
                    </svg>
                </div>
                <span class="status-badge-large badge-late">Terlambat</span>
                <div class="status-title text-red">Pengembalian Terlambat</div>
                <div class="status-message text-red">
                    Buku dikembalikan {{ $hariTerlambat }} hari setelah batas waktu
                </div>
                @if($peminjaman->denda > 0)
                <div class="penalty-box">
                    <div class="penalty-header">
                        <span class="penalty-label">Total Denda</span>
                        <span class="penalty-amount">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</span>
                    </div>
                    <div class="penalty-detail">
                        Denda keterlambatan: Rp {{ number_format($peminjaman->denda / $hariTerlambat, 0, ',', '.') }} × {{ $hariTerlambat }} hari
                    </div>
                </div>
                @endif
            </div>
            @else
            <div class="status-card status-success">
                <div class="status-icon-large icon-success">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <span class="status-badge-large badge-success">Tepat Waktu</span>
                <div class="status-title text-green">Pengembalian Tepat Waktu</div>
                <div class="status-message text-green">
                    Terima kasih telah mengembalikan buku tepat waktu! Anda adalah peminjam yang bertanggung jawab.
                </div>
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="receipt-footer">
            <p class="footer-text">
                Simpan bukti ini sebagai <span class="footer-highlight">tanda pengembalian yang sah</span>
            </p>
            <p class="footer-text">
                Terima kasih telah menggunakan layanan perpustakaan kami
            </p>
            <div class="print-date">
                Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB
            </div>
        </div>
    </div>
</body>
</html>
