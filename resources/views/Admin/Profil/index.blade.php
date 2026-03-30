<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil - Admin</title>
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
                        @if($admin->foto && file_exists(public_path('storage/' . $admin->foto)))
                        <img src="{{ asset('storage/' . $admin->foto) }}"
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
                        {{ $admin->name }}
                    </p>
                    <p class="text-xs text-white/80 mt-0.5 font-medium">
                        {{ ucfirst($admin->role) }}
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
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition"><i class="ri-menu-2-line text-xl"></i></button>
                        <div>
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                                <span>User</span>
                                <i class="ri-arrow-right-s-line text-xs"></i>
                                <span class="text-primary font-medium">Profile</span>
                            </div>
                            <h1 class="text-xl font-bold">Profile</h1>
                        </div>
                    </div>
                    <div class="w-1/3 flex justify-center"></div>
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                @if($admin->foto && file_exists(public_path('storage/' . $admin->foto)))
                                <img src="{{ asset('storage/' . $admin->foto) }}" class="w-9 h-9 rounded-full border border-gray-300 object-cover">
                                @else
                                <img src="{{ asset('img/admin.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                @endif
                                <div class="text-left hidden sm:block"><p class="text-sm font-semibold leading-tight">{{ $admin->name }}</p><p class="text-xs text-gray-500">{{ ucfirst($admin->role) }}</p></div>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                                <a href="{{ route('admin.profil.index') }}" class="dropdown-item"><i class="ri-user-line"></i><span>Profil Saya</span></a>
                                <hr>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="button" onclick="openLogoutModal()" class="dropdown-item w-full text-left text-red-500"><i class="ri-logout-box-r-line"></i><span>Logout</span></button>
                                    <div id="logoutModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
                                        <div id="logoutBox" class="bg-white w-96 rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200">
                                            <div class="flex items-center gap-3 mb-4"><div class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-500 rounded-xl"><i class="ri-logout-box-r-line text-lg"></i></div><h2 class="text-lg font-semibold">Konfirmasi Logout</h2></div>
                                            <p class="text-sm text-gray-600 mb-6">Apakah kamu yakin ingin keluar dari dashboard?</p>
                                            <div class="flex justify-end gap-3"><button type="button" onclick="closeLogoutModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</button><button type="submit" class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">Ya, Logout</button></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="flex-1 p-8 overflow-auto">
                @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                
                <div class="max-w-7xl mx-auto">

                    {{-- ===== SECTION ADMIN ===== --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- KOLOM KIRI - EDIT PASSWORD ADMIN -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 border-b border-gray-100">
                                    <h2 class="text-lg font-semibold">Edit Password</h2>
                                </div>
                                <div class="p-6">
                                    <div class="flex flex-col items-center mb-6">
                                        <div class="relative">
                                            @if($admin->foto && file_exists(public_path('storage/' . $admin->foto)))
                                            <img src="{{ asset('storage/' . $admin->foto) }}" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow">
                                            @else
                                            <img src="{{ asset('img/admin.png') }}" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow">
                                            @endif
                                        </div>
                                        <h3 class="mt-3 font-semibold text-gray-800">{{ $admin->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ ucfirst($admin->role) }}</p>
                                    </div>
                                    <form action="{{ route('admin.profil.updatePassword') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                                                <div class="relative">
                                                    <i class="ri-eye-off-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                    <input type="password" name="current_password" placeholder="Password Saat Ini" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                                </div>
                                                @error('current_password')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                                <div class="relative">
                                                    <i class="ri-eye-off-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                    <input type="password" name="password" placeholder="Password Baru" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                                </div>
                                                @error('password')
                                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                                <div class="relative">
                                                    <i class="ri-eye-off-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex gap-3 mt-6">
                                            <button type="submit" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white py-2.5 rounded-lg font-medium text-sm transition">Perbarui</button>
                                            <button type="button" onclick="window.location.href='{{ route('dashboard.admin') }}'" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg font-medium text-sm transition">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- KOLOM KANAN - EDIT PROFILE ADMIN -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 border-b border-gray-100">
                                    <h2 class="text-lg font-semibold">Edit Profile</h2>
                                </div>
                                <div class="p-6">
                                    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                                <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm" required>
                                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama User</label>
                                                <input type="text" value="{{ strtolower(str_replace(' ', '', $admin->name)) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-sm" disabled>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                                <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm" required>
                                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                                                <div class="flex items-center gap-3">
                                                    <label for="foto-admin" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg cursor-pointer text-sm font-medium transition">Choose File</label>
                                                    <span id="file-name" class="text-sm text-gray-500">No file chosen</span>
                                                    <input type="file" id="foto-admin" name="foto" class="hidden" accept="image/*" onchange="previewImageProfile(event)">
                                                </div>
                                                @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                            </div>
                                        </div>
                                        <div class="flex gap-3 mt-6">
                                            <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-lg font-medium text-sm transition">Simpan Perubahan</button>
                                            <button type="button" onclick="window.location.href='{{ route('dashboard.admin') }}'" class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg font-medium text-sm transition">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== SECTION PETUGAS ===== --}}
                    @if($petugas->count() > 0)
                    @foreach($petugas as $i => $p)
                    <div class="mt-8">
                        <!-- Label nama petugas -->
                        <div class="flex items-center gap-3 mb-4">
                            @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                            <img src="{{ asset('storage/' . $p->foto) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                            @else
                            <img src="{{ asset('img/petugas.png') }}" class="w-8 h-8 rounded-full border border-gray-200">
                            @endif
                            <h2 class="text-base font-bold text-gray-700">Edit Profil Petugas — {{ $p->name }}</h2>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- KOLOM KIRI - PASSWORD PETUGAS -->
                            <div class="lg:col-span-1">
                                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                    <div class="px-6 py-4 border-b border-gray-100">
                                        <h3 class="text-lg font-semibold">Edit Password</h3>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex flex-col items-center mb-6">
                                            @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                                            <img src="{{ asset('storage/' . $p->foto) }}" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow">
                                            @else
                                            <img src="{{ asset('img/petugas.png') }}" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow">
                                            @endif
                                            <h3 class="mt-3 font-semibold text-gray-800">{{ $p->name }}</h3>
                                            <p class="text-sm text-gray-500">Petugas</p>
                                        </div>
                                        <form action="{{ route('admin.profil.updatePetugas', $p->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="only_password" value="1">
                                            <div class="space-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                                    <div class="relative">
                                                        <i class="ri-eye-off-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                        <input type="password" name="password" placeholder="Password Baru" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                                    <div class="relative">
                                                        <i class="ri-eye-off-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex gap-3 mt-6">
                                                <button type="submit" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white py-2.5 rounded-lg font-medium text-sm transition">Perbarui</button>
                                                <button type="button" onclick="window.location.href='{{ route('dashboard.admin') }}'" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg font-medium text-sm transition">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- KOLOM KANAN - EDIT PROFIL PETUGAS -->
                            <div class="lg:col-span-2">
                                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                    <div class="px-6 py-4 border-b border-gray-100">
                                        <h3 class="text-lg font-semibold">Edit Profile</h3>
                                    </div>
                                    <div class="p-6">
                                        <form action="{{ route('admin.profil.updatePetugas', $p->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="space-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                                    <input type="text" name="name" value="{{ old('name', $p->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm" required>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama User</label>
                                                    <input type="text" value="{{ strtolower(str_replace(' ', '', $p->name)) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-sm" disabled>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                                    <input type="email" name="email" value="{{ old('email', $p->email) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm" required>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                                                    <div class="flex items-center gap-3">
                                                        <label for="foto-petugas-{{ $p->id }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg cursor-pointer text-sm font-medium transition">Choose File</label>
                                                        <span id="file-name-{{ $p->id }}" class="text-sm text-gray-500">No file chosen</span>
                                                        <input type="file" id="foto-petugas-{{ $p->id }}" name="foto" class="hidden" accept="image/*"
                                                            onchange="document.getElementById('file-name-{{ $p->id }}').textContent = this.files[0]?.name || 'No file chosen'">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex gap-3 mt-6">
                                                <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-lg font-medium text-sm transition">Simpan Perubahan</button>
                                                <button type="button" onclick="window.location.href='{{ route('dashboard.admin') }}'" class="px-6 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg font-medium text-sm transition">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif

                </div>
            </section>
        </main>
    </div>
    @include('Admin.Layouts.styles')
    <script>
        function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}
        function openLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');modal.classList.remove('hidden');modal.classList.add('flex');setTimeout(()=>{box.classList.remove('scale-90','opacity-0');box.classList.add('scale-100','opacity-100')},10)}
        function closeLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');const dropdown=document.getElementById('profileDropdown');box.classList.remove('scale-100','opacity-100');box.classList.add('scale-90','opacity-0');setTimeout(()=>{modal.classList.add('hidden');modal.classList.remove('flex');dropdown.classList.add('hidden')},200)}
        function toggleProfileDropdown(){document.getElementById('profileDropdown').classList.toggle('hidden')}
        window.addEventListener('click',function(e){const dropdown=document.getElementById('profileDropdown');const button=e.target.closest('[onclick="toggleProfileDropdown()"]');if(!e.target.closest('#profileDropdown')&&!button){dropdown.classList.add('hidden')}});
        function previewImageProfile(event){
            const file=event.target.files[0];
            const fileName=document.getElementById('file-name');
            if(file && fileName){ fileName.textContent=file.name }
        }
    </script>
@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')
</body>
</html>