<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>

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
            <header class="bg-white px-8 py-4 border-b shrink-0 relative z-40">
                <div class="flex items-center justify-between">

                    <!-- KIRI -->
                    <div class="flex items-center gap-4 w-1/3">

                        <button onclick="toggleSidebar()"
                            class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>

                        <div>
                            <h1 class="text-xl font-bold">Dashboard Petugas</h1>
                            <p class="text-gray-500 text-sm">Dashboard Petugas</p>
                        </div>

                    </div>

                    <!-- TENGAH -->
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('petugas.search') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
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

                                <img src="{{ asset('img/petugas.png') }}"
                                    class="w-9 h-9 rounded-full border border-gray-300">

                                <div class="text-left hidden sm:block">
                                    <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">Petugas</p>
                                </div>

                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>

                            <!-- DROPDOWN -->
                            <div id="profileDropdown"
                                class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">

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
            <h1 class="text-2xl font-bold">Dashboard Petugas</h1>
            <p class="text-gray-500 text-sm mt-1">
                Ringkasan aktivitas perpustakaan hari ini
            </p>
        </div>

        <!-- STAT -->
        <div class="grid grid-cols-4 gap-5">

            {{-- BUKU --}}
            <a href="{{ route('petugas.buku.index') }}" class="stat-card-new bg-gradient-to-br from-blue-500 to-blue-600">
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
            <a href="{{ route('petugas.kategori.index') }}" class="stat-card-new bg-gradient-to-br from-cyan-500 to-cyan-600">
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

            {{-- PEMINJAMAN --}}
            <a href="{{ route('petugas.peminjaman.index') }}" class="stat-card-new bg-gradient-to-br from-red-500 to-red-600">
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
            <a href="{{ route('petugas.pengembalian.index') }}" class="stat-card-new bg-gradient-to-br from-emerald-500 to-emerald-600">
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

            {{-- LAPORAN --}}
            <a href="{{ route('petugas.laporan.index') }}" class="stat-card-new bg-gradient-to-br from-indigo-500 to-indigo-600">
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
        }

        .dropdown-item {
            display: flex;
            gap: 10px;
            padding: 12px 16px;
        }

        .dropdown-item:hover {
            background: #f3f4f6;
        }
    </style>

    <style>
    .stat-card {
        @apply bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300;
    }
    .stat-card:hover {
        @apply shadow-xl -translate-y-2;
    }
    .stat-card .icon {
        @apply w-14 h-14 flex items-center justify-center rounded-xl mb-4;
    }
    .stat-card p {
        @apply text-gray-500 text-sm font-medium;
    }
    .stat-card h2 {
        @apply text-3xl font-bold text-gray-800 mt-1;
    }
    </style>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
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

    <!-- Chart Section -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Statistik Peminjaman</h2>
                <p class="text-sm text-gray-500 mt-1">7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <div class="w-3 h-3 bg-primary rounded-full"></div>
                <span>Peminjaman</span>
            </div>
        </div>
        
        <canvas id="peminjamanChart" class="w-full" style="max-height: 300px;"></canvas>
    </div>

    </section>
    </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        <!-- Header dengan Gradient Hijau -->
        <div class="bg-gradient-to-br from-primary via-primary to-primaryDark px-6 py-5 relative overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-12 -mt-12"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full -ml-8 -mb-8"></div>
            
            <div class="flex items-center justify-between relative z-10">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="ri-notification-badge-line text-white text-2xl animate-pulse"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-xl drop-shadow-sm">Peminjaman Baru!</h3>
                        <p class="text-white/90 text-sm font-medium" id="notificationCount">0 pengajuan baru</p>
                    </div>
                </div>
                <button onclick="closeNotification()" class="w-8 h-8 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-lg transition-all duration-200 group">
                    <i class="ri-close-line text-white text-xl group-hover:rotate-90 transition-transform duration-200"></i>
                </button>
            </div>
        </div>

        <!-- Content -->
        <div id="notificationContent" class="p-6 max-h-[400px] overflow-y-auto bg-gradient-to-b from-gray-50/50 to-white">
            <!-- Content will be inserted here -->
        </div>

        <!-- Footer Button -->
        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100/50 border-t border-gray-200">
            <a href="{{ route('petugas.peminjaman.index') }}" class="block w-full text-center py-3 bg-gradient-to-r from-primary to-primaryDark text-white rounded-xl hover:shadow-lg hover:scale-[1.02] transition-all duration-200 font-semibold">
                <i class="ri-list-check-2 mr-2"></i>Lihat Semua Peminjaman
            </a>
        </div>
    </div>

    <script>
        let notificationShown = false;

        function checkNewPeminjaman() {
            fetch('{{ route("petugas.peminjaman.check-new") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.has_new && !notificationShown) {
                        showNotification(data);
                        notificationShown = true;
                    }
                })
                .catch(error => console.error('Error checking peminjaman:', error));
        }

        function showNotification(data) {
            const popup = document.getElementById('notificationPopup');
            const content = document.getElementById('notificationContent');
            const countText = document.getElementById('notificationCount');
            
            countText.textContent = `${data.count} pengajuan baru`;
            
            let html = '';
            data.data.forEach(item => {
                const date = new Date(item.created_at).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                html += `
                    <div class="mb-4 pb-4 border-b border-gray-200 last:border-0 hover:bg-primary/5 p-4 rounded-xl transition-all duration-200">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-primaryDark rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                <i class="ri-user-line text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-gray-800 text-base">${item.user.name}</p>
                                <p class="text-sm text-gray-600 mt-1">Mengajukan peminjaman buku:</p>
                                <div class="mt-2 p-3 bg-primary/10 rounded-lg border border-primary/20">
                                    <p class="text-sm font-bold text-primary">${item.buku.judul}</p>
                                </div>
                                <div class="flex items-center gap-2 mt-3 text-xs text-gray-500">
                                    <i class="ri-time-line text-primary"></i>
                                    <span>${date}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            content.innerHTML = html;
            
            popup.classList.remove('hidden');
            setTimeout(() => {
                popup.classList.remove('scale-95', 'opacity-0');
                popup.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            // Play notification sound (optional)
            playNotificationSound();
            
            // Mark as notified
            const ids = data.data.map(item => item.id);
            fetch('{{ route("petugas.peminjaman.mark-notified") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: ids })
            });
        }

        function closeNotification() {
            const popup = document.getElementById('notificationPopup');
            popup.classList.remove('scale-100', 'opacity-100');
            popup.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                popup.classList.add('hidden');
                notificationShown = false;
            }, 300);
        }

        function playNotificationSound() {
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                
                // Triple beep notification sound (lebih nyaring dan jelas!)
                const beeps = [
                    { time: 0, frequency: 800, duration: 0.15 },
                    { time: 0.2, frequency: 1000, duration: 0.15 },
                    { time: 0.4, frequency: 1200, duration: 0.2 }
                ];
                
                beeps.forEach(beep => {
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    oscillator.frequency.value = beep.frequency;
                    oscillator.type = 'sine';
                    
                    // Volume lebih keras
                    gainNode.gain.setValueAtTime(0.5, audioContext.currentTime + beep.time);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + beep.time + beep.duration);
                    
                    oscillator.start(audioContext.currentTime + beep.time);
                    oscillator.stop(audioContext.currentTime + beep.time + beep.duration);
                });
                
                console.log('🔔 Notification sound played!');
            } catch (error) {
                console.error('Error playing sound:', error);
            }
        }

        // Check for new peminjaman every 1 second (SUPER CEPAT!)
        setInterval(checkNewPeminjaman, 1000);
        
        // Check immediately on page load
        checkNewPeminjaman();
    </script>

    <!-- Chart Script -->
    <script>
        const ctx = document.getElementById('peminjamanChart').getContext('2d');
        const statistikData = @json($statistikPeminjaman);
        
        const labels = statistikData.map(item => item.tanggal);
        const data = statistikData.map(item => item.jumlah);
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Peminjaman',
                    data: data,
                    borderColor: '#0f9d8a',
                    backgroundColor: 'rgba(15, 157, 138, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#0f9d8a',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#0f9d8a',
                        borderWidth: 1,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Peminjaman: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6b7280'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6b7280'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>

@include('Petugas.Layouts.notification')
@include('Petugas.Layouts.notification-pengembalian')

</body>

</html>
