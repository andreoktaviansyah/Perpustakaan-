<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $katalog->judul }} - Detail Buku</title>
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
                        <a href="{{ route('user.katalog.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <i class="ri-arrow-left-line text-xl"></i>
                        </a>
                        <h1 class="text-xl font-bold text-gray-800">Detail Buku</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('dashboard.user') }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            <i class="ri-dashboard-line"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-8">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="grid md:grid-cols-3 gap-8 p-8">
                    <!-- Cover Buku -->
                    <div class="md:col-span-1">
                        <div class="aspect-[3/4] bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl overflow-hidden flex items-center justify-center">
                            @if($katalog->cover && file_exists(public_path('storage/' . $katalog->cover)))
                            <img src="{{ asset('storage/' . $katalog->cover) }}" class="w-full h-full object-cover" alt="{{ $katalog->judul }}">
                            @else
                            <i class="ri-book-2-line text-white text-8xl"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Buku -->
                    <div class="md:col-span-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-lg font-semibold">
                            {{ $katalog->kategori->nama ?? 'Tanpa Kategori' }}
                        </span>
                        <h1 class="text-3xl font-bold text-gray-800 mt-4">{{ $katalog->judul }}</h1>
                        
                        <div class="mt-6 space-y-4">
                            <div class="flex items-start gap-3">
                                <i class="ri-user-line text-gray-400 text-xl mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Penulis</p>
                                    <p class="text-gray-800 font-semibold">{{ $katalog->penulis }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="ri-building-line text-gray-400 text-xl mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Penerbit</p>
                                    <p class="text-gray-800 font-semibold">{{ $katalog->penerbit }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="ri-calendar-line text-gray-400 text-xl mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Tahun Terbit</p>
                                    <p class="text-gray-800 font-semibold">{{ $katalog->tahun_terbit }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="ri-file-list-line text-gray-400 text-xl mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">ISBN</p>
                                    <p class="text-gray-800 font-semibold">{{ $katalog->isbn ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="ri-stack-line text-gray-400 text-xl mt-1"></i>
                                <div>
                                    <p class="text-sm text-gray-500">Stok Tersedia</p>
                                    <p class="text-gray-800 font-semibold {{ $katalog->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $katalog->stok > 0 ? $katalog->stok . ' buku' : 'Stok Habis' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($katalog->deskripsi)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Deskripsi</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $katalog->deskripsi }}</p>
                        </div>
                        @endif

                        <div class="mt-8 flex gap-3">
                            @if($katalog->stok > 0)
                            <button class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition font-semibold">
                                <i class="ri-book-mark-line"></i> Pinjam Buku
                            </button>
                            @else
                            <button disabled class="px-6 py-3 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed font-semibold">
                                <i class="ri-close-circle-line"></i> Stok Habis
                            </button>
                            @endif
                            <a href="{{ route('user.katalog.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                                <i class="ri-arrow-left-line"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
