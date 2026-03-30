<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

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

        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-gradient-to-br from-primary via-primary to-primaryDark
                  text-white flex flex-col transition-all duration-300 shadow-2xl relative overflow-hidden">

            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -ml-12 -mb-12"></div>

            <!-- PROFILE -->
            <div class="px-4 pt-6 pb-4 flex flex-col items-center text-center relative z-10">

                <!-- FOTO PROFILE -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-white/20 rounded-full blur-xl group-hover:bg-white/30 transition-all duration-300"></div>
                    <div class="relative p-1 bg-white/10 rounded-full backdrop-blur-sm">
                        @if(Auth::user()->foto && file_exists(public_path('storage/' . Auth::user()->foto)))
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                            class="sidebar-photo w-16 h-16 rounded-full border-2 border-white/70 shadow-lg transition-all duration-300 group-hover:scale-105 object-cover">
                        @else
                        <img src="{{ asset('img/admin.png') }}"
                            class="sidebar-photo w-16 h-16 rounded-full border-2 border-white/70 shadow-lg transition-all duration-300 group-hover:scale-105">
                        @endif
                    </div>
                </div>

                <!-- NAMA & ROLE -->
                <div class="profile-text mt-3 transition-all duration-300">
                    <p class="font-bold text-sm leading-tight text-white drop-shadow-sm">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-white/80 mt-0.5 font-medium">
                        {{ Auth::user()->role == 'admin' ? 'Administrator' : ucfirst(Auth::user()->role) }}
                    </p>
                </div>

            </div>

            <hr class="mx-4 border-white/20">

            <!-- MENU -->
            <nav class="flex-1 px-3 py-4 overflow-y-auto overflow-x-hidden scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent">
                <ul class="space-y-1">

                    <li>
                        <a href="{{ route('dashboard.admin') }}"
                            class="menu {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.buku.index') }}"
                            class="menu {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="menu-text">Kelola Buku</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.kategori.index') }}"
                            class="menu {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span class="menu-text">Kelola Kategori</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.petugas.index') }}"
                            class="menu {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="menu-text">Kelola Petugas</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.user.index') }}"
                            class="menu {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="menu-text">Kelola User</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.peminjaman.index') }}"
                            class="menu {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span class="menu-text">Kelola Peminjaman</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.pengembalian.index') }}"
                            class="menu {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            <span class="menu-text">Kelola Pengembalian</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.ulasan.index') }}"
                            class="menu {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            <span class="menu-text">Kelola Ulasan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="menu {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <header class="bg-white px-8 py-4 border-b shrink-0 relative z-40">
                <div class="flex items-center justify-between">

                    <!-- KIRI -->
                    <div class="flex items-center gap-4 w-1/3">

                        <button onclick="toggleSidebar()"
                            class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>

                        <div>
                            <h1 class="text-xl font-bold">Dashboard Admin</h1>
                            <p class="text-gray-500 text-sm">Dashboard Admin</p>
                        </div>

                    </div>

                    <!-- TENGAH -->
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('admin.search') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

                                <input type="text" name="q" placeholder="Cari data..." required
                                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>

                            <button type="submit"
                                class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                                Cari
                            </button>
                        </form>
                    </div>

                    <!-- KANAN -->
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()"
                                class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">

                                @if(Auth::user()->foto && file_exists(public_path('storage/' . Auth::user()->foto)))
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                                    class="w-9 h-9 rounded-full border border-gray-300 object-cover">
                                @else
                                <img src="{{ asset('img/admin.png') }}"
                                    class="w-9 h-9 rounded-full border border-gray-300">
                                @endif

                                <div class="text-left hidden sm:block">
                                    <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->role == 'admin' ? 'Administrator' : ucfirst(Auth::user()->role) }}</p>
                                </div>

                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>

                            <!-- DROPDOWN -->
                            <div id="profileDropdown"
                                class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">

                                <a href="{{ route('admin.profil.index') }}" class="dropdown-item">
                                    <i class="ri-user-line"></i>
                                    <span>Profil Saya</span>
                                </a>

                                <hr>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="button" onclick="openLogoutModal()"
                                        class="dropdown-item w-full text-left text-red-500">
                                        <i class="ri-logout-box-r-line"></i>
                                        <span>Logout</span>
                                    </button>

                                    <!-- LOGOUT MODAL -->
                                    <div id="logoutModal"
                                        class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">

                                        <div id="logoutBox"
                                            class="bg-white w-96 rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200">

                                            <div class="flex items-center gap-3 mb-4">
                                                <div
                                                    class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-500 rounded-xl">
                                                    <i class="ri-logout-box-r-line text-lg"></i>
                                                </div>
                                                <h2 class="text-lg font-semibold">Konfirmasi Logout</h2>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-6">
                                                Apakah kamu yakin ingin keluar dari dashboard?
                                            </p>

                                            <div class="flex justify-end gap-3">
                                                <button type="button" onclick="closeLogoutModal()"
                                                    class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                                    Batal
                                                </button>
                                                @csrf
                                                <button type="submit"
                                                    class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                                                    Ya, Logout
                                                </button>
                                </form>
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
    <section class="flex-1 p-8 space-y-8 overflow-auto">

        <!-- Alert Messages -->
        @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div>
            <h1 class="text-2xl font-bold">Dashboard Admin</h1>
            <p class="text-gray-500 text-sm mt-1">
                Ringkasan aktivitas perpustakaan hari ini
            </p>
        </div>

        <!-- STAT -->
        <div class="grid grid-cols-4 gap-5">

            {{-- BUKU --}}
            <a href="{{ route('admin.buku.index') }}" class="stat-card-new bg-gradient-to-br from-blue-500 to-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalBuku }}</h2>
                        <p class="text-white/90 text-sm font-medium">Total Buku</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- KATEGORI --}}
            <a href="{{ route('admin.kategori.index') }}" class="stat-card-new bg-gradient-to-br from-cyan-500 to-cyan-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalKategori }}</h2>
                        <p class="text-white/90 text-sm font-medium">Total Kategori</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- PETUGAS --}}
            <a href="{{ route('admin.petugas.index') }}" class="stat-card-new bg-gradient-to-br from-teal-500 to-teal-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalPetugas }}</h2>
                        <p class="text-white/90 text-sm font-medium">Total Petugas</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- USER --}}
            <a href="{{ route('admin.user.index') }}" class="stat-card-new bg-gradient-to-br from-orange-500 to-orange-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalUser }}</h2>
                        <p class="text-white/90 text-sm font-medium">User</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- PEMINJAMAN --}}
            <a href="{{ route('admin.peminjaman.index') }}" class="stat-card-new bg-gradient-to-br from-red-500 to-red-600 relative">
                @if($peminjamanPending > 0)
                <span class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 text-gray-900 rounded-full flex items-center justify-center text-xs font-bold shadow-lg animate-pulse z-10">
                    {{ $peminjamanPending }}
                </span>
                @endif
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalPeminjaman }}</h2>
                        <p class="text-white/90 text-sm font-medium">Peminjaman</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- PENGEMBALIAN --}}
            <a href="{{ route('admin.pengembalian.index') }}" class="stat-card-new bg-gradient-to-br from-emerald-500 to-emerald-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalPengembalian }}</h2>
                        <p class="text-white/90 text-sm font-medium">Pengembalian</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- ULASAN --}}
            <a href="{{ route('admin.ulasan.index') }}" class="stat-card-new bg-gradient-to-br from-purple-500 to-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1">{{ $totalUlasan }}</h2>
                        <p class="text-white/90 text-sm font-medium">Ulasan</p>
                    </div>
                    <div class="icon-new">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                </div>
            </a>

            {{-- LAPORAN --}}
            <a href="{{ route('admin.laporan.index') }}" class="stat-card-new bg-gradient-to-br from-indigo-500 to-indigo-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-4xl font-bold text-white mb-1"><i class="ri-printer-line"></i></h2>
                        <p class="text-white/90 text-sm font-medium">Cetak Laporan</p>
                    </div>
                    <div class="icon-new">
                        <i class="ri-file-chart-line text-5xl"></i>
                    </div>
                </div>
            </a>

        </div>

    </section>
    </main>
    </div>

    <style>
        .sidebar-collapsed {
            width: 80px !important;
        }

        .sidebar-collapsed .profile-text {
            opacity: 0;
            height: 0;
            overflow: hidden;
        }

        .sidebar-collapsed .sidebar-photo {
            width: 40px;
            height: 40px;
        }

        .sidebar-collapsed .menu {
            justify-content: center;
            padding: 10px;
        }

        .sidebar-collapsed .menu svg {
            margin: 0;
        }

        .sidebar-collapsed .menu-text {
            display: none;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, .9);
            transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .menu::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: rgba(255, 255, 255, .15);
            transition: width .3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 14px;
        }

        .menu:hover::before {
            width: 100%;
        }

        .menu:hover {
            background: rgba(255, 255, 255, .08);
            transform: translateX(4px);
            color: white;
        }

        .menu.active {
            background: rgba(255, 255, 255, .2);
            font-weight: 600;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
        }

        .menu.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 70%;
            width: 4px;
            background: white;
            border-radius: 0 4px 4px 0;
            box-shadow: 0 0 10px rgba(255, 255, 255, .5);
        }

        .menu svg {
            position: relative;
            z-index: 1;
            transition: transform .3s ease;
        }

        .menu:hover svg {
            transform: scale(1.1);
        }

        .menu-text {
            position: relative;
            z-index: 1;
        }

        /* Custom Scrollbar */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .2);
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, .3);
        }

        .stat-card-new {
            border-radius: 16px;
            padding: 24px;
            transition: all .3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card-new:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .stat-card-new::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-card-new .icon-new {
            color: rgba(255, 255, 255, 0.3);
            transition: all .3s ease;
        }

        .stat-card-new:hover .icon-new {
            color: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 18px;
            border: 1px solid #e5e7eb;
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 30px rgba(0, 0, 0, .08);
        }

        .stat-card p {
            margin-top: 10px;
            font-size: 13px;
            color: #6b7280;
        }

        .stat-card h2 {
            font-size: 28px;
            font-weight: 700;
        }

        .stat-card .icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            transition: background .2s ease;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #f3f4f6;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                max-height: 0;
            }
            to {
                opacity: 1;
                max-height: 200px;
            }
        }
    </style>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
        }
        function toggleDropdown() {
            document.getElementById('dropdown').classList.toggle('hidden');
        }
    </script>

    <script>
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

                // 🔥 Tambahan ini biar dropdown ikut nutup
                dropdown.classList.add('hidden');

            }, 200);
        }
    </script>

    <script>
        function toggleProfileDropdown() {
            document.getElementById('profileDropdown')
                .classList.toggle('hidden');
        }

        window.addEventListener('click', function (e) {
            const dropdown = document.getElementById('profileDropdown');
            const button = e.target.closest('[onclick="toggleProfileDropdown()"]');

            if (!e.target.closest('#profileDropdown') && !button) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    <script>
        // Listen untuk message dari iframe
        window.addEventListener('message', function(event) {
            if (event.data === 'printClosed') {
                const iframe = document.getElementById('printFrame');
                if (iframe && iframe.parentNode) {
                    iframe.parentNode.removeChild(iframe);
                }
            }
        });
    </script>

    @include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>

</html>
