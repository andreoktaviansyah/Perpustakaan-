<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - Admin</title>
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
        @include('Admin.Layouts.sidebar')
        
        <!-- MAIN -->
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            <!-- HEADER -->
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold">Hasil Pencarian</h1>
                            <p class="text-gray-500 text-sm">Pencarian Global</p>
                        </div>
                    </div>

                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('admin.search') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="q" value="{{ $query }}" placeholder="Cari data..." required
                                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                                Cari
                            </button>
                        </form>
                    </div>

                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                <img src="{{ asset('img/admin.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                <div class="text-left hidden sm:block">
                                    <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">Administrator</p>
                                </div>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">
                                <a href="{{ route('admin.profil.index') }}" class="dropdown-item">
                                    <i class="ri-user-line"></i>
                                    <span>Profil Saya</span>
                                </a>
                                <hr>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left text-red-500">
                                        <i class="ri-logout-box-r-line"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT -->
            <section class="flex-1 p-8 overflow-auto">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold">Hasil Pencarian</h1>
                    <p class="text-gray-500 text-sm mt-1">Menampilkan hasil untuk: <span class="font-semibold text-gray-800">"{{ $query }}"</span></p>
                </div>

                <!-- Buku Results -->
                @if($bukus->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                <i class="ri-book-2-line text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold">Buku</h2>
                                <p class="text-sm text-gray-500">{{ $bukus->count() }} hasil ditemukan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.buku.index') }}" class="text-primary hover:text-primaryDark text-sm font-semibold">
                            Lihat Semua <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($bukus as $buku)
                        <a href="{{ route('admin.buku.show', $buku->id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                            @if($buku->cover && file_exists(public_path('storage/' . $buku->cover)))
                            <img src="{{ asset('storage/' . $buku->cover) }}" class="w-12 h-16 object-cover rounded-lg border border-gray-200">
                            @else
                            <div class="w-12 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="ri-book-line text-gray-400"></i>
                            </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $buku->judul }}</p>
                                <p class="text-sm text-gray-600">{{ $buku->penulis }} • {{ $buku->penerbit }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded">{{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                                    <span class="ml-2">Stok: {{ $buku->stok }}</span>
                                </p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Kategori Results -->
                @if($kategoris->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                                <i class="ri-bookmark-3-line text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold">Kategori</h2>
                                <p class="text-sm text-gray-500">{{ $kategoris->count() }} hasil ditemukan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.kategori.index') }}" class="text-primary hover:text-primaryDark text-sm font-semibold">
                            Lihat Semua <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($kategoris as $kategori)
                        <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                            <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                                <i class="ri-bookmark-line"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $kategori->nama_kategori }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Petugas Results -->
                @if($petugas->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-cyan-100 text-cyan-600 rounded-xl flex items-center justify-center">
                                <i class="ri-user-settings-line text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold">Petugas</h2>
                                <p class="text-sm text-gray-500">{{ $petugas->count() }} hasil ditemukan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.petugas.index') }}" class="text-primary hover:text-primaryDark text-sm font-semibold">
                            Lihat Semua <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($petugas as $p)
                        <a href="{{ route('admin.petugas.show', $p->id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                            @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                            <img src="{{ asset('storage/' . $p->foto) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                            @else
                            <img src="{{ asset('img/petugas.png') }}" class="w-10 h-10 rounded-full border border-gray-200">
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $p->name }}</p>
                                <p class="text-sm text-gray-600">{{ $p->email }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- User Results -->
                @if($users->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                                <i class="ri-group-line text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold">User</h2>
                                <p class="text-sm text-gray-500">{{ $users->count() }} hasil ditemukan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.user.index') }}" class="text-primary hover:text-primaryDark text-sm font-semibold">
                            Lihat Semua <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <a href="{{ route('admin.user.show', $user->id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                            @if($user->foto && file_exists(public_path('storage/' . $user->foto)))
                            <img src="{{ asset('storage/' . $user->foto) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                            @else
                            <img src="{{ asset('img/user.png') }}" class="w-10 h-10 rounded-full border border-gray-200">
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Peminjaman Results -->
                @if($peminjamans->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                                <i class="ri-hand-coin-line text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold">Peminjaman</h2>
                                <p class="text-sm text-gray-500">{{ $peminjamans->count() }} hasil ditemukan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.peminjaman.index') }}" class="text-primary hover:text-primaryDark text-sm font-semibold">
                            Lihat Semua <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($peminjamans as $peminjaman)
                        <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $peminjaman->buku->judul }}</p>
                                <p class="text-sm text-gray-600">Peminjam: {{ $peminjaman->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }} - 
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}
                                    <span class="ml-2 px-2 py-0.5 bg-{{ $peminjaman->status == 'approved' ? 'green' : ($peminjaman->status == 'pending' ? 'yellow' : 'red') }}-100 text-{{ $peminjaman->status == 'approved' ? 'green' : ($peminjaman->status == 'pending' ? 'yellow' : 'red') }}-700 rounded text-xs">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- No Results -->
                @if($bukus->count() == 0 && $kategoris->count() == 0 && $petugas->count() == 0 && $users->count() == 0 && $peminjamans->count() == 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak Ada Hasil</h3>
                    <p class="text-gray-600">Tidak ditemukan hasil untuk pencarian "{{ $query }}"</p>
                    <a href="{{ route('dashboard.admin') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                        Kembali ke Dashboard
                    </a>
                </div>
                @endif
            </section>
        </main>
    </div>

    @include('Admin.Layouts.styles')
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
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
    </script>
@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>
</html>
