<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Ulasan - User</title>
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
                            <h1 class="text-xl font-bold">Tulis Ulasan</h1>
                            <p class="text-gray-500 text-sm">Berikan ulasan untuk buku yang sudah Anda baca</p>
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
                <div class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <!-- HEADER -->
                        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-primary/5 to-primary/10">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-800">Isi Tulis Ulasan:</h2>
                                    <p class="text-sm text-gray-500">Berikan penilaian dan komentar Anda</p>
                                </div>
                            </div>
                        </div>

                        <!-- CONTENT -->
                        <div class="p-8">
                            <!-- Form Pilih Buku -->
                            <form action="{{ route('user.ulasan.store') }}" method="POST" class="space-y-6">
                                @csrf
                                
                                <!-- Pilih Buku -->
                                <div id="selectBukuContainer">
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <svg class="w-5 h-5 inline-block mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        <span id="labelBuku">Pilih Buku yang Ingin Diulas</span>
                                    </label>
                                    
                                    <!-- Dropdown untuk pilih buku (akan disembunyikan jika dari parameter) -->
                                    <select name="buku_id" id="selectBuku" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent text-gray-700">
                                        <option value="">-- Pilih Buku --</option>
                                        @foreach($bukuDipinjam as $peminjaman)
                                        <option value="{{ $peminjaman->buku->id }}" {{ request('buku_id') == $peminjaman->buku->id ? 'selected' : '' }}>
                                            {{ $peminjaman->buku->judul }} - {{ $peminjaman->buku->penulis }}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                    <!-- Info buku yang dipilih (akan ditampilkan jika dari parameter) -->
                                    <div id="selectedBukuInfo" class="hidden w-full px-4 py-3 bg-primary/10 border-2 border-primary rounded-xl">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800" id="selectedBukuTitle"></p>
                                                <p class="text-xs text-gray-600" id="selectedBukuAuthor"></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($bukuDipinjam->isEmpty())
                                    <p class="text-sm text-red-500 mt-2">Anda belum mengembalikan buku apapun. Silakan kembalikan buku terlebih dahulu untuk menulis ulasan.</p>
                                    @endif
                                </div>

                                <!-- Rating -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <span class="text-yellow-500">⭐</span> Rating (1-5 bintang)
                                    </label>
                                    <div class="flex gap-3 items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="rating" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} class="hidden peer">
                                            <div class="flex flex-col items-center gap-2 p-3 border-2 border-gray-200 rounded-xl hover:border-yellow-400 peer-checked:border-yellow-400 peer-checked:bg-yellow-50 transition">
                                                <svg class="w-8 h-8 text-gray-300 group-hover:text-yellow-400 peer-checked:text-yellow-400 transition" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                                <span class="text-xs font-semibold text-gray-600 group-hover:text-yellow-600 peer-checked:text-yellow-600">{{ $i }}</span>
                                            </div>
                                        </label>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Komentar / Isi Ulasan -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        <svg class="w-5 h-5 inline-block mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        📝 Komentar / Isi Ulasan
                                    </label>
                                    <textarea name="ulasan" rows="6" required placeholder="Tulis ulasan Anda tentang buku ini..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent resize-none text-gray-700"></textarea>
                                </div>

                                <!-- Buttons -->
                                <div class="flex justify-end gap-3 pt-4 border-t">
                                    <a href="{{ route('user.katalog.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition font-medium">
                                        Batal
                                    </a>
                                    <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl hover:bg-primaryDark transition font-medium flex items-center gap-2" {{ $bukuDipinjam->isEmpty() ? 'disabled' : '' }}>
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Kirim Ulasan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @include('User.Layouts.styles')
    
    <script>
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

        // Auto-focus ke textarea jika ada buku yang dipilih dari parameter
        document.addEventListener('DOMContentLoaded', function() {
            const selectBuku = document.getElementById('selectBuku');
            const selectedBukuInfo = document.getElementById('selectedBukuInfo');
            const urlParams = new URLSearchParams(window.location.search);
            const bukuId = urlParams.get('buku_id');
            
            if (bukuId && selectBuku.value) {
                // Sembunyikan dropdown
                selectBuku.classList.add('hidden');
                
                // Ubah label
                document.getElementById('labelBuku').textContent = 'Buku yang Akan Diulas';
                
                // Tampilkan info buku yang dipilih
                const selectedOption = selectBuku.options[selectBuku.selectedIndex];
                const bukuText = selectedOption.text;
                const parts = bukuText.split(' - ');
                
                document.getElementById('selectedBukuTitle').textContent = parts[0];
                document.getElementById('selectedBukuAuthor').textContent = parts[1] || '';
                selectedBukuInfo.classList.remove('hidden');
                
                // Scroll ke form
                setTimeout(() => {
                    const textarea = document.querySelector('textarea[name="ulasan"]');
                    if (textarea) {
                        textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        textarea.focus();
                    }
                }, 300);
            }
        });
    </script>
</body>
</html>
