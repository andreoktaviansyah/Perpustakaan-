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
                <img src="{{ asset('img/petugas.png') }}"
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
                {{ ucfirst(Auth::user()->role) }}
            </p>
        </div>

    </div>

    <hr class="mx-4 border-white/20">

    <!-- MENU -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto overflow-x-hidden scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent">
        <ul class="space-y-1">

            <li>
                <a href="{{ route('dashboard.petugas') }}"
                    class="menu {{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.buku.index') }}"
                    class="menu {{ request()->routeIs('petugas.buku.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span class="menu-text">Kelola Buku</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.kategori.index') }}"
                    class="menu {{ request()->routeIs('petugas.kategori.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="menu-text">Kelola Kategori</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.peminjaman.index') }}"
                    class="menu {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    <span class="menu-text">Kelola Peminjaman</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.pengembalian.index') }}"
                    class="menu {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                    <span class="menu-text">Kelola Pengembalian</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.ulasan.index') }}"
                    class="menu {{ request()->routeIs('petugas.ulasan.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <span class="menu-text">Kelola Ulasan</span>
                </a>
            </li>

            <li>
                <a href="{{ route('petugas.laporan.index') }}"
                    class="menu {{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="menu-text">Laporan</span>
                </a>
            </li>

        </ul>
    </nav>
</aside>
