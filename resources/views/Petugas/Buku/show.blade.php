<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Petugas</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="icon" type="public/img" href="{{ asset('img/logo.png') }}">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f9d8a',
                        primaryDark: '#0b7f70'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#f3f5f7] text-gray-800 overflow-hidden">

    <div class="h-screen flex overflow-hidden">

        @include('Petugas.Layouts.sidebar')

        <!-- MAIN -->
        <main class="flex-1 flex flex-col h-full overflow-hidden">

            <!-- HEADER -->
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">

                    <!-- KIRI -->
                    <div class="flex items-center gap-4">

                        <button onclick="toggleSidebar()"
                            class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>

                        <div>
                            <h1 class="text-xl font-bold">Detail Buku</h1>
                            <p class="text-gray-500 text-sm">Informasi lengkap buku</p>
                        </div>

                    </div>

                    <!-- KANAN -->
                    <div class="flex justify-end">
                        <a href="{{ route('petugas.buku.index') }}" 
                           class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Kembali</span>
                        </a>
                    </div>

                </div>
            </header>

    <!-- CONTENT -->
    <section class="flex-1 p-8 overflow-auto">

        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            
            <!-- HEADER -->
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold">Detail Buku</h2>
                <p class="text-sm text-gray-500 mt-1">Informasi lengkap tentang buku</p>
            </div>

            <!-- CONTENT -->
            <div class="p-6">
                <div class="grid md:grid-cols-5 gap-6">
                    <div class="md:col-span-2">
                        @if($buku->cover)
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="w-full max-w-[280px] mx-auto rounded-xl shadow-lg">
                        @else
                        <div class="w-full max-w-[280px] mx-auto aspect-[3/4] bg-gradient-to-br from-gray-200 to-gray-300 rounded-xl flex items-center justify-center">
                            <i class="ri-book-line text-5xl text-gray-400"></i>
                        </div>
                    </div>
                    
                    <div class="md:col-span-3 space-y-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-1">{{ $buku->judul }}</h2>
                            <p class="text-base text-gray-600">oleh {{ $buku->penulis }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-0.5">Penerbit</p>
                                <p class="font-semibold text-sm text-gray-800">{{ $buku->penerbit }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-0.5">Tahun Terbit</p>
                                <p class="font-semibold text-sm text-gray-800">{{ $buku->tahun_terbit }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-0.5">Kategori</p>
                                <p class="font-semibold text-sm text-gray-800">{{ $buku->kategori->nama_kategori ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500 mb-0.5">Stok</p>
                                <p class="font-semibold text-sm text-gray-800">{{ $buku->stok }} Buku</p>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-base font-semibold text-gray-800 mb-2">Deskripsi</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $buku->deskripsi }}</p>
                        </div>
                        
                        <div class="flex gap-2 pt-2">
                            <a href="{{ route('petugas.buku.edit', $buku) }}" class="flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white text-sm rounded-lg hover:bg-yellow-600 transition">
                                <i class="ri-edit-line"></i>
                                <span>Edit Buku</span>
                            </a>
                            <form action="{{ route('admin.buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition">
                                    <i class="ri-delete-bin-line"></i>
                                    <span>Hapus Buku</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            </div>
        </div>

    </section>
    </main>
    </div>

    @include('Petugas.Layouts.styles')

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
        }
    </script>



@include('Petugas.Layouts.notification')
@include('Petugas.Layouts.notification-pengembalian')

</body>

</html>


