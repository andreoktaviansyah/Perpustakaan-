<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - User</title>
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
        @include('User.Layouts.sidebar')
        
        <!-- MAIN -->
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            <!-- HEADER -->
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <!-- KIRI -->
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold">Katalog Buku</h1>
                            <p class="text-gray-500 text-sm">Jelajahi koleksi buku perpustakaan</p>
                        </div>
                    </div>

                    <!-- TENGAH - SEARCH -->
                    <div class="w-1/3 flex justify-center">
                        <form method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Cari</button>
                        </form>
                    </div>

                    <!-- KANAN - PROFILE -->
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                @if(Auth::user()->foto && file_exists(public_path('storage/' . Auth::user()->foto)))
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="w-9 h-9 rounded-full border border-gray-300 object-cover">
                                @else
                                <img src="{{ asset('img/user.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                @endif
                                <div class="text-left hidden sm:block">
                                    <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
                                </div>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="button" onclick="openLogoutModal()" class="dropdown-item w-full text-left text-red-500">
                                        <i class="ri-logout-box-r-line"></i>
                                        <span>Logout</span>
                                    </button>
                                    <div id="logoutModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
                                        <div id="logoutBox" class="bg-white w-96 rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200">
                                            <div class="flex items-center gap-3 mb-4">
                                                <div class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-500 rounded-xl">
                                                    <i class="ri-logout-box-r-line text-lg"></i>
                                                </div>
                                                <h2 class="text-lg font-semibold">Konfirmasi Logout</h2>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-6">Apakah kamu yakin ingin keluar dari dashboard?</p>
                                            <div class="flex justify-end gap-3">
                                                <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</button>
                                                <button type="submit" class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">Ya, Logout</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT -->
            <section class="flex-1 p-8 overflow-auto">
                @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif
                @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="font-semibold">Terjadi kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside ml-8">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- HEADER TABLE -->
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold">Daftar Buku</h2>
                            <p class="text-sm text-gray-500 mt-1">Total {{ $bukus->total() }} buku</p>
                        </div>
                        <!-- Filter Kategori -->
                        <form method="GET" class="flex items-center gap-3">
                            <select name="kategori" class="px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent text-sm" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                                @endforeach
                            </select>
                            @if(request('search') || request('kategori'))
                            <a href="{{ route('user.katalog.index') }}" class="w-10 h-10 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300 transition flex items-center justify-center shadow-md hover:shadow-lg" title="Reset Filter">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </a>
                            @endif
                        </form>
                    </div>

                    <!-- TABLE -->
                    <div class="overflow-hidden">
                        <table class="w-full table-fixed">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="w-12 px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="w-32 px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Cover</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Judul</th>
                                    <th class="w-40 px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Penulis</th>
                                    <th class="w-32 px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ISBN</th>
                                    <th class="w-32 px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                                    <th class="w-20 px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Stok</th>
                                    <th class="w-24 px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($bukus as $index => $buku)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $bukus->firstItem() + $index }}</td>
                                    <td class="px-4 py-3">
                                        @if($buku->cover && file_exists(public_path('storage/' . $buku->cover)))
                                        <div class="w-24 h-32 bg-gray-50 rounded-lg flex items-center justify-center mx-auto">
                                            <img src="{{ asset('storage/' . $buku->cover) }}" class="max-w-full max-h-full object-contain rounded-lg shadow-sm">
                                        </div>
                                        @else
                                        <div class="w-24 h-32 bg-gray-200 rounded-lg flex items-center justify-center mx-auto">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-semibold text-gray-800">{{ $buku->judul }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $buku->penerbit ?? '-' }} • {{ $buku->tahun_terbit ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $buku->penulis }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $buku->isbn ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if($buku->kategori)
                                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg">{{ $buku->kategori->nama_kategori }}</span>
                                        @else
                                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-500 text-xs rounded-lg">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-lg font-semibold">
                                            {{ $buku->stok }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-center gap-2">
                                                @if($buku->stok > 0)
                                                <button onclick="pinjamBuku({{ $buku->id }}, '{{ $buku->judul }}')"
                                                   class="p-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition"
                                                   title="Pinjam Buku">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                    </svg>
                                                </button>
                                                @else
                                                <button disabled class="p-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed" title="Stok Habis">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        <p class="text-lg font-semibold">Tidak ada buku ditemukan</p>
                                        <p class="text-sm mt-1">Coba ubah filter atau kata kunci pencarian</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="px-6 py-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Menampilkan <span class="font-semibold">{{ $bukus->firstItem() ?? 0 }}</span> 
                                sampai <span class="font-semibold">{{ $bukus->lastItem() ?? 0 }}</span> 
                                dari <span class="font-semibold">{{ $bukus->total() }}</span> data
                            </div>
                            
                            @if($bukus->hasPages() || $bukus->total() > 0)
                            <nav class="flex items-center gap-1">
                                {{-- Previous Button --}}
                                @if ($bukus->onFirstPage())
                                    <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </span>
                                @else
                                    <a href="{{ $bukus->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </a>
                                @endif

                                {{-- Page Numbers --}}
                                @for ($i = 1; $i <= $bukus->lastPage(); $i++)
                                    @if($i == $bukus->currentPage())
                                        <span class="px-4 py-2 text-sm text-white bg-primary rounded-lg font-semibold">
                                            {{ $i }}
                                        </span>
                                    @else
                                        <a href="{{ $bukus->url($i) }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            {{ $i }}
                                        </a>
                                    @endif
                                @endfor

                                {{-- Next Button --}}
                                @if ($bukus->hasMorePages())
                                    <a href="{{ $bukus->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @else
                                    <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                                @endif
                            </nav>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Pinjam Buku -->
    <div id="pinjamModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
        <div id="pinjamBox" class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200 mx-4">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 flex items-center justify-center bg-primary/10 text-primary rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold">Pinjam Buku</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Anda akan meminjam buku: <strong id="bukuJudul"></strong></p>
            <form action="{{ route('user.peminjaman.store') }}" method="POST" onsubmit="console.log('Form submitted!'); return true;">
                @csrf
                <input type="hidden" name="buku_id" id="bukuId">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Buku</label>
                    <input type="number" name="jumlah" min="1" max="3" value="1" required class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Maksimal 3 buku</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggalPinjam" value="" min="" required class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggalKembali" value="" min="" required class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Boleh sama dengan tanggal pinjam (peminjaman kilat)</p>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closePinjamModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white hover:bg-primaryDark transition">Pinjam Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    @include('User.Layouts.styles')
    
    <script>
        // FORCE NEW VERSION - Clear cache!
        console.log('=== KATALOG SCRIPT VERSION 4.0 LOADED ===');
        
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
        }

        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const box = document.getElementById('logoutBox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                box.classList.remove('scale-90', 'opacity-0');
                box.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            const box = document.getElementById('logoutBox');
            const dropdown = document.getElementById('profileDropdown');
            box.classList.remove('scale-100', 'opacity-100');
            box.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                dropdown.classList.add('hidden');
            }, 200);
        }

        function toggleProfileDropdown() {
            document.getElementById('profileDropdown').classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const button = e.target.closest('[onclick="toggleProfileDropdown()"]');
            if (!e.target.closest('#profileDropdown') && !button) {
                dropdown.classList.add('hidden');
            }
        });

        // FUNGSI BARU dengan nama berbeda untuk bypass cache
        function pinjamBuku(bukuId, bukuJudul) {
            console.log('=== PINJAM BUKU V8 ===');
            console.log('Buku ID:', bukuId);
            console.log('Judul:', bukuJudul);
            
            const modal = document.getElementById('pinjamModal');
            const box = document.getElementById('pinjamBox');
            
            document.getElementById('bukuId').value = bukuId;
            document.getElementById('bukuJudul').textContent = bukuJudul;
            
            const tanggalPinjam = document.getElementById('tanggalPinjam');
            const tanggalKembali = document.getElementById('tanggalKembali');
            
            // Ambil tanggal hari ini
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            const hariIni = yyyy + '-' + mm + '-' + dd;
            
            console.log('Tanggal Pinjam (default):', hariIni);
            console.log('Tanggal Kembali (default sama):', hariIni);
            
            // Set tanggal pinjam (bisa pilih hari ini atau nanti)
            tanggalPinjam.value = hariIni;
            tanggalPinjam.min = hariIni; // Minimal hari ini
            
            // Set tanggal kembali SAMA dengan tanggal pinjam
            tanggalKembali.value = hariIni;
            tanggalKembali.min = hariIni;
            
            // OTOMATIS update tanggal kembali ketika tanggal pinjam berubah
            tanggalPinjam.addEventListener('change', function() {
                const tglPinjam = this.value;
                // Tanggal kembali otomatis sama dengan tanggal pinjam
                tanggalKembali.value = tglPinjam;
                tanggalKembali.min = tglPinjam; // Minimal sama dengan tanggal pinjam
                console.log('Tanggal pinjam berubah ke:', tglPinjam);
                console.log('Tanggal kembali otomatis update ke:', tglPinjam);
            });
            
            // Buka modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                box.classList.remove('scale-90', 'opacity-0');
                box.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closePinjamModal() {
            const modal = document.getElementById('pinjamModal');
            const box = document.getElementById('pinjamBox');
            box.classList.remove('scale-100', 'opacity-100');
            box.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
        }

        // Auto-hide success and error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Auto-hide script loaded');
            
            // Cari semua alert
            const alerts = document.querySelectorAll('.bg-green-50, .bg-red-50');
            console.log('Found alerts:', alerts.length);
            
            alerts.forEach(alert => {
                console.log('Setting timeout for alert');
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        alert.remove();
                        console.log('Alert removed');
                    }, 500);
                }, 5000);
            });
        });
        
        // Update tanggal kembali saat tanggal pinjam berubah
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Ready - Setup listeners V5');
            
            const tanggalPinjam = document.getElementById('tanggalPinjam');
            const tanggalKembali = document.getElementById('tanggalKembali');
            
            if (tanggalPinjam && tanggalKembali) {
                tanggalPinjam.addEventListener('change', function() {
                    console.log('Tanggal pinjam berubah:', this.value);
                    
                    // Set tanggal kembali SAMA dengan tanggal pinjam
                    tanggalKembali.value = this.value;
                    tanggalKembali.min = this.value;
                    
                    console.log('Tanggal kembali diset:', this.value);
                });
            }
        });
    </script>

    <script>
        // Auto-refresh stock buku ketika ada perubahan (approve peminjaman)
        let lastStockUpdate = null;
        
        function checkStockUpdate() {
            console.log('🔍 [USER KATALOG] Checking stock update...');
            
            fetch('{{ route("user.katalog.check-stock-update") }}')
                .then(response => response.json())
                .then(data => {
                    console.log('📊 [USER KATALOG] Stock check result:', data);
                    console.log('Last update stored:', lastStockUpdate);
                    console.log('New update:', data.last_update);
                    
                    if (lastStockUpdate === null) {
                        // First load, simpan timestamp
                        lastStockUpdate = data.last_update;
                        console.log('✅ [USER KATALOG] Initial timestamp saved:', lastStockUpdate);
                    } else if (lastStockUpdate !== data.last_update) {
                        // Ada perubahan stock, reload halaman dengan smooth
                        console.log('📦 [USER KATALOG] Stock buku berubah! Reloading...');
                        console.log('Old:', lastStockUpdate);
                        console.log('New:', data.last_update);
                        sessionStorage.setItem('stockUpdated', 'true');
                        window.location.reload();
                    }
                })
                .catch(error => console.error('❌ [USER KATALOG] Error checking stock update:', error));
        }
        
        // Check setiap 3 detik
        console.log('🚀 [USER KATALOG] Starting stock check interval...');
        setInterval(checkStockUpdate, 3000);
        checkStockUpdate();
        
        // Tampilkan notifikasi setelah reload jika stock berubah
        window.addEventListener('DOMContentLoaded', function() {
            if (sessionStorage.getItem('stockUpdated') === 'true') {
                console.log('✨ [USER KATALOG] Stock was updated, showing animation...');
                sessionStorage.removeItem('stockUpdated');
                
                // Highlight card yang stock-nya berubah dengan animasi
                setTimeout(() => {
                    const stockBadges = document.querySelectorAll('.stock-badge');
                    console.log('[USER KATALOG] Found stock badges:', stockBadges.length);
                    stockBadges.forEach(badge => {
                        badge.classList.add('animate-pulse');
                        setTimeout(() => {
                            badge.classList.remove('animate-pulse');
                        }, 3000);
                    });
                }, 100);
            }
        });
    </script>
</body>
</html>

