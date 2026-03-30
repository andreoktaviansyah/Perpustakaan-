<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="icon" type="public/img" href="{{ asset('img/logo.png') }}">

    <!-- Meta tags untuk flash messages -->
    @if(session('success'))
    <meta name="success-message" content="{{ session('success') }}">
    @endif
    @if(session('error'))
    <meta name="error-message" content="{{ session('error') }}">
    @endif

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

        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-gradient-to-b from-primary to-primaryDark
                  text-white flex flex-col transition-all duration-300 shadow-xl">

            <!-- PROFILE -->
            <div class="px-4 pt-6 pb-4 flex flex-col items-center text-center">

                <!-- FOTO PROFILE -->
                <div class="p-1 bg-white/10 rounded-full">
                    <img src="{{ asset('img/admin.png') }}"
                        class="sidebar-photo  w-16 h-16  rounded-full  border border-white/70  shadow-sm transition-all duration-300">
                </div>

                <!-- NAMA & ROLE -->
                <div class="profile-text mt-2 transition-all duration-300">
                    <p class="font-semibold text-sm leading-tight text-white">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-white/70">
                        {{ ucfirst(Auth::user()->role) }}
                    </p>
                </div>

            </div>

            <hr class="mx-5 border-white/20">

            <!-- MENU -->
            <nav class="flex-1 px-3 py-4 overflow-hidden">
                <ul class="space-y-0.5">

                    <li>
                        <a href="{{ route('dashboard.admin') }}"
                            class="menu {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.buku.index') }}"
                            class="menu {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="menu-text">Kelola Buku</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.kategori.index') }}"
                            class="menu {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span class="menu-text">Kelola Kategori</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.petugas.index') }}"
                            class="menu {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="menu-text">Kelola Petugas</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.user.index') }}"
                            class="menu {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="menu-text">Kelola User</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.peminjaman.index') }}"
                            class="menu {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span class="menu-text">Kelola Peminjaman</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.pengembalian.index') }}"
                            class="menu {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            <span class="menu-text">Kelola Pengembalian</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="menu {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="menu-text">Laporan</span>
                        </a>
                    </li>

                </ul>
            </nav>
        </aside>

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
                            <h1 class="text-xl font-bold">Edit Buku</h1>
                            <p class="text-gray-500 text-sm">Perbarui informasi buku</p>
                        </div>

                    </div>

                    <!-- KANAN -->
                    <div class="flex justify-end">
                        <a href="{{ route('admin.buku.index') }}" 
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

                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold">Form Edit Buku</h2>
                            <p class="text-sm text-gray-500 mt-1">Perbarui data buku di bawah ini</p>
                        </div>

                        <form action="{{ route('admin.buku.update', $buku) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-2 gap-6">
                                
                                <!-- Judul -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Buku <span class="text-red-500">*</span></label>
                                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" required
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('judul') border-red-500 @enderror">
                                    @error('judul')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Penulis -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Penulis <span class="text-red-500">*</span></label>
                                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('penulis') border-red-500 @enderror">
                                    @error('penulis')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Penerbit -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Penerbit <span class="text-red-500">*</span></label>
                                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('penerbit') border-red-500 @enderror">
                                    @error('penerbit')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Tahun Terbit -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Terbit <span class="text-red-500">*</span></label>
                                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required min="1900" max="2100"
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('tahun_terbit') border-red-500 @enderror">
                                    @error('tahun_terbit')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- ISBN -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">ISBN <span class="text-red-500">*</span></label>
                                    <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}" required
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('isbn') border-red-500 @enderror">
                                    @error('isbn')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Kategori -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                                    <select name="kategori_id" required
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('kategori_id') border-red-500 @enderror">
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Stok -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Stok <span class="text-red-500">*</span></label>
                                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" required min="0"
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('stok') border-red-500 @enderror">
                                    @error('stok')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Cover -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cover Buku</label>
                                    @if($buku->cover)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $buku->cover) }}" class="w-24 h-32 object-cover rounded-lg shadow-sm">
                                        <p class="text-xs text-gray-500 mt-1">Cover saat ini</p>
                                    </div>
                                    @endif
                                    <input type="file" name="cover" accept="image/*"
                                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent @error('cover') border-red-500 @enderror">
                                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah cover. Format: JPG, PNG. Maksimal 2MB</p>
                                    @error('cover')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Buttons -->
                            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                                <a href="{{ route('admin.buku.index') }}" 
                                   class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                                    Batal
                                </a>
                                <button type="submit" 
                                    class="px-6 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                                    Update Buku
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </section>
        </main>
    </div>

    @include('Admin.Layouts.styles')

    <!-- SweetAlert Handler -->
    <script src="{{ asset('js/sweetalert-handler.js') }}"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
        }

        // Validasi perubahan data sebelum submit
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const originalData = new FormData(form);
            
            // Simpan data original
            const originalValues = {};
            for (let [key, value] of originalData.entries()) {
                if (key !== '_token' && key !== '_method') {
                    originalValues[key] = value;
                }
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const currentData = new FormData(form);
                let hasChanges = false;
                
                // Cek apakah ada perubahan
                for (let [key, value] of currentData.entries()) {
                    if (key !== '_token' && key !== '_method') {
                        // Untuk file input, cek apakah ada file baru
                        if (key === 'cover') {
                            if (value && value.size > 0) {
                                hasChanges = true;
                                break;
                            }
                        } else {
                            // Untuk input lainnya, bandingkan nilai
                            if (originalValues[key] !== value) {
                                hasChanges = true;
                                break;
                            }
                        }
                    }
                }

                if (!hasChanges) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Ada Perubahan',
                        text: 'Silakan lakukan perubahan pada salah satu data buku terlebih dahulu sebelum menyimpan.',
                        confirmButtonColor: '#0f9d8a',
                        confirmButtonText: 'OK'
                    });
                } else {
                    // Jika ada perubahan, submit form
                    form.submit();
                }
            });
        });
    </script>

@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>

</html>
