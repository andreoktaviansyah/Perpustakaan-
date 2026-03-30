<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - User</title>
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
                        <a href="{{ route('user.peminjaman.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <i class="ri-arrow-left-line text-xl"></i>
                        </a>
                        <h1 class="text-xl font-bold text-gray-800">Detail Peminjaman</h1>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-bold text-gray-800">Informasi Peminjaman</h2>
                            @if($peminjaman->status == 'pending')
                            <span class="px-4 py-2 bg-yellow-100 text-yellow-700 text-sm rounded-lg font-semibold">
                                <i class="ri-time-line"></i> Menunggu Persetujuan
                            </span>
                            @elseif($peminjaman->status == 'approved')
                            <span class="px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg font-semibold">
                                <i class="ri-checkbox-circle-line"></i> Disetujui
                            </span>
                            @elseif($peminjaman->status == 'rejected')
                            <span class="px-4 py-2 bg-red-100 text-red-700 text-sm rounded-lg font-semibold">
                                <i class="ri-close-circle-line"></i> Ditolak
                            </span>
                            @elseif($peminjaman->status == 'dikembalikan')
                            <span class="px-4 py-2 bg-blue-100 text-blue-700 text-sm rounded-lg font-semibold">
                                <i class="ri-check-double-line"></i> Dikembalikan
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Info Buku -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-3">Buku yang Dipinjam</h3>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                <div class="w-16 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded flex items-center justify-center flex-shrink-0">
                                    <i class="ri-book-2-line text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">{{ $peminjaman->buku->judul }}</p>
                                    <p class="text-sm text-gray-600">{{ $peminjaman->buku->penulis }}</p>
                                    <p class="text-xs text-gray-500">{{ $peminjaman->buku->penerbit }} • {{ $peminjaman->buku->tahun_terbit }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Tanggal -->
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 mb-2">Tanggal Pinjam</h3>
                                <div class="flex items-center gap-2 text-gray-800">
                                    <i class="ri-calendar-line text-blue-500"></i>
                                    <span>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 mb-2">Tanggal Kembali</h3>
                                <div class="flex items-center gap-2 text-gray-800">
                                    <i class="ri-calendar-check-line text-green-500"></i>
                                    <span>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Peminjam -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2">Peminjam</h3>
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('img/user.png') }}" class="w-10 h-10 rounded-full border-2 border-blue-200">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $peminjaman->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $peminjaman->user->email }}</p>
                                </div>
                            </div>
                        </div>

                        @if($peminjaman->catatan)
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 mb-2">Catatan</h3>
                            <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">{{ $peminjaman->catatan }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="p-6 border-t border-gray-100">
                        <a href="{{ route('user.peminjaman.index') }}" class="inline-block px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            <i class="ri-arrow-left-line"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
