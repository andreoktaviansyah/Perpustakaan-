<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengembalian - User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="icon" type="public/img" href="{{ asset('img/logo.png') }}">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm sticky top-0 z-10">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('user.pengembalian.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <i class="ri-arrow-left-line text-xl"></i>
                        </a>
                        <h1 class="text-xl font-bold text-gray-800">Detail Pengembalian</h1>
                    </div>
                </div>
            </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-bold text-gray-800">Informasi Pengembalian</h2>
                            @php
                                $deadline = \Carbon\Carbon::parse($pengembalian->deadline);
                                $tanggalDikembalikan = $pengembalian->tanggal_pengembalian ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian) : now();
                                $terlambat = $tanggalDikembalikan->gt($deadline);
                            @endphp
                            @if($terlambat)
                            <span class="px-4 py-2 bg-red-100 text-red-700 text-sm rounded-lg font-semibold">
                                <i class="ri-alert-line"></i> Terlambat {{ $tanggalDikembalikan->diffInDays($deadline) }} hari
                            </span>
                            @else
                            <span class="px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg font-semibold">
                                <i class="ri-check-line"></i> Tepat Waktu
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Info Buku -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-3">Buku yang Dikembalikan</h3>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                <div class="w-16 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded flex items-center justify-center flex-shrink-0">
                                    <i class="ri-book-2-line text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">{{ $pengembalian->buku->judul }}</p>
                                    <p class="text-sm text-gray-600">{{ $pengembalian->buku->penulis }}</p>
                                    <p class="text-xs text-gray-500">{{ $pengembalian->buku->penerbit }} • {{ $pengembalian->buku->tahun_terbit }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Tanggal -->
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 mb-2">Tanggal Pinjam</h3>
                                <div class="flex items-center gap-2 text-gray-800">
                                    <i class="ri-calendar-line text-blue-500"></i>
                                    <span>{{ \Carbon\Carbon::parse($pengembalian->tanggal_pinjam)->format('d F Y') }}</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 mb-2">Batas Kembali</h3>
                                <div class="flex items-center gap-2 text-gray-800">
                                    <i class="ri-calendar-check-line text-orange-500"></i>
                                    <span>{{ \Carbon\Carbon::parse($pengembalian->deadline)->format('d F Y') }}</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 mb-2">Tanggal Dikembalikan</h3>
                                <div class="flex items-center gap-2 text-gray-800">
                                    <i class="ri-calendar-event-line text-green-500"></i>
                                    <span>{{ $pengembalian->tanggal_pengembalian ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d F Y') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Durasi Peminjaman -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2">Durasi Peminjaman</h3>
                            <div class="p-4 bg-blue-50 rounded-lg">
                                <p class="text-gray-800">
                                    <i class="ri-time-line text-blue-500"></i>
                                    {{ \Carbon\Carbon::parse($pengembalian->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($pengembalian->tanggal_pengembalian ?? now())) }} hari
                                </p>
                            </div>
                        </div>

                        @if($pengembalian->denda && $pengembalian->denda > 0)
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2">Denda</h3>
                            <div class="p-4 bg-red-50 rounded-lg">
                                <p class="text-red-700 font-bold text-lg">
                                    <i class="ri-money-dollar-circle-line"></i>
                                    Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="p-6 border-t border-gray-100">
                        <a href="{{ route('user.pengembalian.index') }}" class="inline-block px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            <i class="ri-arrow-left-line"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
