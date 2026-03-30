<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Peminjaman - Petugas</title>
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
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition"><i class="ri-menu-2-line text-xl"></i></button>
                        <div><h1 class="text-xl font-bold">Kelola Peminjaman</h1><p class="text-gray-500 text-sm">Manajemen data peminjaman buku</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('petugas.peminjaman.index') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1"><i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari peminjaman..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"></div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Cari</button>
                        </form>
                    </div>
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                <img src="{{ asset('img/Petugas.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                <div class="text-left hidden sm:block"><p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p><p class="text-xs text-gray-500">Petugasistrator</p></div>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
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
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div><h2 class="text-lg font-semibold">Daftar Peminjaman</h2><p class="text-sm text-gray-500 mt-1">Total {{ $peminjamen->total() }} peminjaman</p></div>
                    </div>
                    <div class="overflow-x-auto table-scroll-container">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama User</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Judul Buku</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Pinjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Pengembalian</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Penalty</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($peminjamen as $index => $peminjaman)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjamen->firstItem() + $index }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-800">{{ $peminjaman->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $peminjaman->user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm font-semibold text-gray-800 truncate" title="{{ $peminjaman->buku->judul }}">{{ $peminjaman->buku->judul }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $peminjaman->buku->penulis }} • {{ $peminjaman->buku->tahun_terbit }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjaman->deadline->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $peminjaman->tanggal_pengembalian ? $peminjaman->tanggal_pengembalian->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($peminjaman->status == 'pending')
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-lg font-semibold">Pending</span>
                                        @elseif($peminjaman->status == 'dipinjam')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg font-semibold">Dipinjam</span>
                                        @elseif($peminjaman->status == 'dikembalikan')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-lg font-semibold">Dikembalikan</span>
                                        @elseif($peminjaman->status == 'ditolak')
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-lg font-semibold">Ditolak</span>
                                        @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-lg font-semibold">{{ ucfirst($peminjaman->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($peminjaman->status == 'dikembalikan')
                                            @php
                                                $hariTerlambat = 0;
                                                if ($peminjaman->tanggal_pengembalian && $peminjaman->deadline) {
                                                    $tanggalKembali = \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->startOfDay();
                                                    $deadline = \Carbon\Carbon::parse($peminjaman->deadline)->startOfDay();
                                                    if ($tanggalKembali->gt($deadline)) {
                                                        $hariTerlambat = $tanggalKembali->diffInDays($deadline);
                                                    }
                                                }
                                            @endphp
                                            @if($hariTerlambat > 0)
                                            <span class="text-sm font-semibold text-red-600">
                                                +{{ $hariTerlambat }} poin
                                            </span>
                                            @else
                                            <span class="text-sm text-green-600 whitespace-nowrap">Tepat waktu</span>
                                            @endif
                                        @else
                                        <span class="text-sm text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($peminjaman->status == 'pending')
                                            <form action="{{ route('petugas.peminjaman.approve', $peminjaman) }}" method="POST" class="approve-form">
                                                @csrf
                                                <button type="button" onclick="confirmApprove(this)" class="p-2 bg-green-100 text-green-600 rounded-lg hover:bg-green-200 transition" title="Setujui">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('petugas.peminjaman.reject', $peminjaman) }}" method="POST" class="reject-form">
                                                @csrf
                                                <button type="button" onclick="confirmReject(this)" class="p-2 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-200 transition" title="Tolak">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </form>
                                            @endif
                                            <form action="{{ route('petugas.peminjaman.destroy', $peminjaman) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete(this, 'Hapus Peminjaman?', 'Data peminjaman akan dihapus permanen!')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="px-6 py-12 text-center text-gray-500"><svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg><p class="text-lg font-semibold">Belum ada data peminjaman</p><p class="text-sm mt-1">Data peminjaman akan muncul di sini</p></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="px-6 py-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Menampilkan <span class="font-semibold">{{ $peminjamen->firstItem() ?? 0 }}</span> 
                                sampai <span class="font-semibold">{{ $peminjamen->lastItem() ?? 0 }}</span> 
                                dari <span class="font-semibold">{{ $peminjamen->total() }}</span> data
                            </div>
                            
                            @if($peminjamen->hasPages() || $peminjamen->total() > 0)
                            <nav class="flex items-center gap-1">
                                {{-- Previous Button --}}
                                @if ($peminjamen->onFirstPage())
                                    <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </span>
                                @else
                                    <a href="{{ $peminjamen->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </a>
                                @endif

                                {{-- Page Numbers --}}
                                @for ($i = 1; $i <= $peminjamen->lastPage(); $i++)
                                    @if($i == $peminjamen->currentPage())
                                        <span class="px-4 py-2 text-sm text-white bg-primary rounded-lg font-semibold">
                                            {{ $i }}
                                        </span>
                                    @else
                                        <a href="{{ $peminjamen->url($i) }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            {{ $i }}
                                        </a>
                                    @endif
                                @endfor

                                {{-- Next Button --}}
                                @if ($peminjamen->hasMorePages())
                                    <a href="{{ $peminjamen->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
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
    @include('Petugas.Layouts.styles')
    
    <style>
        /* Hide scrollbar tapi tetap bisa scroll */
        .table-scroll-container {
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE and Edge */
        }
        
        .table-scroll-container::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }
        
        /* Cursor jadi tangan saat hover */
        .table-scroll-container {
            cursor: grab;
            user-select: none; /* Prevent text selection saat drag */
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        
        .table-scroll-container:active {
            cursor: grabbing;
        }
        
        /* Smooth animation untuk row baru */
        @keyframes fadeInRow {
            from {
                opacity: 0;
                transform: translateY(-10px);
                background-color: rgba(15, 157, 138, 0.1);
            }
            to {
                opacity: 1;
                transform: translateY(0);
                background-color: transparent;
            }
        }
        
        .new-row-animation {
            animation: fadeInRow 0.8s ease-out;
        }
        
        /* Highlight row baru dengan warna hijau yang fade */
        @keyframes highlightNew {
            0% {
                background-color: rgba(15, 157, 138, 0.2);
            }
            100% {
                background-color: transparent;
            }
        }
        
        .highlight-new {
            animation: highlightNew 3s ease-out;
        }
    </style>
    
    <script>
        function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}
        function openLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');modal.classList.remove('hidden');modal.classList.add('flex');setTimeout(()=>{box.classList.remove('scale-90','opacity-0');box.classList.add('scale-100','opacity-100')},10)}
        function closeLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');const dropdown=document.getElementById('profileDropdown');box.classList.remove('scale-100','opacity-100');box.classList.add('scale-90','opacity-0');setTimeout(()=>{modal.classList.add('hidden');modal.classList.remove('flex');dropdown.classList.add('hidden')},200)}
        function toggleProfileDropdown(){document.getElementById('profileDropdown').classList.toggle('hidden')}
        window.addEventListener('click',function(e){const dropdown=document.getElementById('profileDropdown');const button=e.target.closest('[onclick="toggleProfileDropdown()"]');if(!e.target.closest('#profileDropdown')&&!button){dropdown.classList.add('hidden')}})
        
        // Drag to scroll functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.querySelector('.table-scroll-container');
            let isDown = false;
            let startX;
            let scrollLeft;

            slider.addEventListener('mousedown', (e) => {
                isDown = true;
                slider.style.cursor = 'grabbing';
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });

            slider.addEventListener('mouseleave', () => {
                isDown = false;
                slider.style.cursor = 'grab';
            });

            slider.addEventListener('mouseup', () => {
                isDown = false;
                slider.style.cursor = 'grab';
            });

            slider.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 2; // Scroll speed
                slider.scrollLeft = scrollLeft - walk;
            });
        });
        
        // Auto-refresh data tabel ketika ada peminjaman baru
        let isRefreshing = false;
        
        // Flag untuk disable auto-check notification dari notification.blade.php
        window.disableNotificationAutoCheck = true;
        
        function checkAndRefreshData() {
            // Jangan check kalau sedang dalam proses refresh
            if (isRefreshing) return;
            
            fetch('{{ route("petugas.peminjaman.check-new") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.has_new) {
                        console.log('🔄 Data peminjaman baru terdeteksi, simpan ke sessionStorage dan reload...');
                        isRefreshing = true;
                        
                        // Simpan data popup ke sessionStorage sebelum reload
                        sessionStorage.setItem('showPeminjamanPopup', 'true');
                        sessionStorage.setItem('peminjamanPopupData', JSON.stringify(data));
                        
                        // Mark as notified dulu
                        const ids = data.data.map(item => item.id);
                        fetch('{{ route("petugas.peminjaman.mark-notified") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ ids: ids })
                        }).then(() => {
                            // Langsung reload setelah mark notified
                            window.location.reload();
                        });
                    }
                })
                .catch(error => console.error('Error checking new data:', error));
        }
        
        // Check setiap 3 detik untuk data baru
        setInterval(checkAndRefreshData, 3000);
        
        // Setelah reload, cek apakah perlu menampilkan popup
        window.addEventListener('DOMContentLoaded', function() {
            if (sessionStorage.getItem('showPeminjamanPopup') === 'true') {
                const data = JSON.parse(sessionStorage.getItem('peminjamanPopupData'));
                sessionStorage.removeItem('showPeminjamanPopup');
                sessionStorage.removeItem('peminjamanPopupData');
                
                // Tambahkan animasi smooth untuk row baru di tabel
                setTimeout(() => {
                    const tableRows = document.querySelectorAll('tbody tr');
                    // Ambil row pertama (data terbaru biasanya di atas)
                    if (tableRows.length > 0) {
                        // Highlight beberapa row pertama sesuai jumlah data baru
                        const newRowCount = Math.min(data.count, tableRows.length);
                        for (let i = 0; i < newRowCount; i++) {
                            tableRows[i].classList.add('new-row-animation', 'highlight-new');
                        }
                    }
                }, 100);
                
                // Tunggu sebentar agar halaman selesai load
                setTimeout(() => {
                    // Tampilkan popup secara manual
                    const popup = document.getElementById('notificationPopup');
                    const content = document.getElementById('notificationContent');
                    const countText = document.getElementById('notificationCount');
                    
                    if (!popup || !content || !countText) return;
                    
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
                        
                        let userPhoto = '';
                        if (item.user.foto && item.user.foto !== '' && item.user.foto !== null) {
                            userPhoto = `<img src="/storage/${item.user.foto}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='/img/user.png';">`;
                        } else {
                            userPhoto = `<img src="/img/user.png" class="w-full h-full object-cover">`;
                        }
                        
                        html += `
                            <div class="mb-4 pb-4 border-b border-gray-200 last:border-0 hover:bg-primary/5 p-4 rounded-xl transition-all duration-200">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 shadow-md overflow-hidden border-2 border-primary/20">
                                        ${userPhoto}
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
                    
                    console.log('🎉 Menampilkan popup setelah reload...');
                    popup.classList.remove('hidden');
                    setTimeout(() => {
                        popup.classList.remove('scale-95', 'opacity-0');
                        popup.classList.add('scale-100', 'opacity-100');
                    }, 10);
                    
                    // Play sound
                    if (typeof playNotificationSound === 'function') {
                        playNotificationSound();
                    }
                    
                    // Auto-hide after 10 seconds
                    setTimeout(() => {
                        if (typeof closeNotification === 'function') {
                            closeNotification();
                        }
                    }, 10000);
                }, 300);
            }
        });
        
        // Fungsi konfirmasi approve
        function confirmApprove(button) {
            Swal.fire({
                title: 'Setujui Peminjaman?',
                text: 'Peminjaman akan disetujui dan stok buku akan berkurang',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sessionStorage.setItem('peminjaman_success', 'Peminjaman berhasil disetujui!');
                    button.closest('form').submit();
                }
            });
        }
        
        // Fungsi konfirmasi reject
        function confirmReject(button) {
            Swal.fire({
                title: 'Tolak Peminjaman?',
                text: 'Peminjaman akan ditolak dan user akan diberi notifikasi',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sessionStorage.setItem('peminjaman_success', 'Peminjaman berhasil ditolak!');
                    button.closest('form').submit();
                }
            });
        }
    </script>

    <!-- SweetAlert Handler -->
    <script src="{{ asset('js/sweetalert-handler.js') }}"></script>

@include('Petugas.Layouts.notification')
@include('Petugas.Layouts.notification-pengembalian')

</body>
</html>

