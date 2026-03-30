<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Petugas</title>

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
                            <h1 class="text-xl font-bold">Edit Kategori</h1>
                            <p class="text-gray-500 text-sm">Perbarui informasi kategori</p>
                        </div>

                    </div>

                    <!-- KANAN -->
                    <div class="flex justify-end">
                        <a href="{{ route('petugas.kategori.index') }}" 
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

                <div class="max-w-2xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold">Form Edit Kategori</h2>
                            <p class="text-sm text-gray-500 mt-1">Perbarui data kategori di bawah ini</p>
                        </div>

                        <form action="{{ route('petugas.kategori.update', $kategori) }}" method="POST" class="p-6 space-y-6">
                            @csrf
                            @method('PUT')

                            <!-- Nama Kategori -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('nama_kategori') border-red-500 @enderror"
                                    placeholder="Contoh: Fiksi, Non-Fiksi, Sejarah">
                                @error('nama_kategori')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                                <textarea name="deskripsi" rows="4"
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('deskripsi') border-red-500 @enderror"
                                    placeholder="Deskripsi kategori (opsional)">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                                @error('deskripsi')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                                <a href="{{ route('petugas.kategori.index') }}" 
                                   class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                                    Batal
                                </a>
                                <button type="submit" 
                                    class="px-6 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                                    Update Kategori
                                </button>
                            </div>

                        </form>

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

