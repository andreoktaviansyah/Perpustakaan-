<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Petugas</title>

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
                            <h1 class="text-xl font-bold">Edit Buku</h1>
                            <p class="text-gray-500 text-sm">Perbarui informasi buku</p>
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

                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-lg font-semibold">Form Edit Buku</h2>
                            <p class="text-sm text-gray-500 mt-1">Perbarui data buku di bawah ini</p>
                        </div>

                        <form action="{{ route('petugas.buku.update', $buku) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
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
                                <a href="{{ route('petugas.buku.index') }}" 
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

    @include('Petugas.Layouts.styles')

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

@include('Petugas.Layouts.notification')
@include('Petugas.Layouts.notification-pengembalian')

</body>

</html>

