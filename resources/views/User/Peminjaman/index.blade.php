<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - User</title>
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
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold">Riwayat Peminjaman</h1>
                            <p class="text-gray-500 text-sm">Daftar buku yang Anda pinjam</p>
                        </div>
                    </div>
                    <div class="w-1/3 flex justify-center">
                        <form class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" placeholder="Cari peminjaman..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Cari</button>
                        </form>
                    </div>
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
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold">Daftar Peminjaman</h2>
                            <p class="text-sm text-gray-500 mt-1">Total {{ $peminjamans->total() }} peminjaman</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto table-scroll-container">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Buku & Penulis</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Pinjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Pengembalian</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($peminjamans as $index => $peminjaman)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjamans->firstItem() + $index }}</td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm font-semibold text-gray-800 truncate" title="{{ $peminjaman->buku->judul }}">{{ $peminjaman->buku->judul }}</p>
                                            <p class="text-xs text-gray-500 mt-1 truncate">{{ $peminjaman->buku->penulis }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($peminjaman->deadline)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $peminjaman->tanggal_pengembalian ? \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($peminjaman->status == 'pending')
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">
                                            Menunggu Approval
                                        </span>
                                        @elseif($peminjaman->status == 'dipinjam')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">
                                            Dipinjam
                                        </span>
                                        @elseif($peminjaman->status == 'menunggu_pengembalian')
                                        <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">
                                            Menunggu Approval
                                        </span>
                                        @elseif($peminjaman->status == 'ditolak')
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">
                                            Ditolak
                                        </span>
                                        @elseif($peminjaman->status == 'dikembalikan')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">
                                            Dikembalikan
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($peminjaman->status == 'dipinjam')
                                                <button onclick="openKembalikanModal({{ $peminjaman->id }}, '{{ $peminjaman->buku->judul }}')"
                                                   class="p-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition"
                                                   title="Kembalikan Buku">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                                    </svg>
                                                </button>
                                            @elseif($peminjaman->status == 'dikembalikan')
                                                <button onclick="printBukti('{{ route('user.peminjaman.cetak-bukti', $peminjaman->id) }}')"
                                                   class="p-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition"
                                                   title="Print Bukti">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                    </svg>
                                                </button>
                                            @elseif($peminjaman->status == 'menunggu_pengembalian')
                                                <span class="text-xs text-gray-400 italic">Menunggu approval</span>
                                            @elseif($peminjaman->status == 'pending')
                                                <span class="text-xs text-gray-400 italic">Menunggu approval</span>
                                            @elseif($peminjaman->status == 'ditolak')
                                                <span class="text-xs text-gray-400 italic">-</span>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Akses ditutup</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                        </svg>
                                        <p class="text-lg font-semibold">Belum ada peminjaman</p>
                                        <p class="text-sm mt-1">Mulai pinjam buku dari katalog</p>
                                        <a href="{{ route('user.katalog.index') }}" class="inline-block mt-4 px-6 py-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition">
                                            <i class="ri-book-line"></i> Lihat Katalog
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($peminjamans->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $peminjamans->links() }}
                    </div>
                    @endif
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Kembalikan Buku -->
    <div id="kembalikanModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
        <div id="kembalikanBox" class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200 mx-4">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 flex items-center justify-center bg-primary/10 text-primary rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold">Ajukan Pengembalian</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Anda akan mengajukan pengembalian buku: <strong id="bukuJudulKembali"></strong></p>
            <p class="text-sm text-gray-600 mb-6">Setelah disetujui admin/petugas, status akan berubah menjadi "Sudah Dikembalikan"</p>
            <form id="formKembalikan" method="POST">
                @csrf
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeKembalikanModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white hover:bg-primaryDark transition">Ajukan Pengembalian</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ulasan -->
    <div id="ulasanModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
        <div id="ulasanBox" class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200 mx-4">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 flex items-center justify-center bg-yellow-100 text-yellow-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold">Tulis Ulasan</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Berikan ulasan untuk buku: <strong id="bukuJudulUlasan"></strong></p>
            <p class="text-sm text-gray-500 mb-6">Fitur ulasan sedang dalam pengembangan. Terima kasih!</p>
            <div class="flex justify-end">
                <button type="button" onclick="closeUlasanModal()" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Tutup</button>
            </div>
        </div>
    </div>

    @include('User.Layouts.styles')
    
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
    </style>
    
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

        function openKembalikanModal(peminjamanId, bukuJudul) {
            const modal = document.getElementById('kembalikanModal');
            const box = document.getElementById('kembalikanBox');
            const form = document.getElementById('formKembalikan');
            document.getElementById('bukuJudulKembali').textContent = bukuJudul;
            form.action = `/user/peminjaman/${peminjamanId}/return`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                box.classList.remove('scale-90', 'opacity-0');
                box.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeKembalikanModal() {
            const modal = document.getElementById('kembalikanModal');
            const box = document.getElementById('kembalikanBox');
            box.classList.remove('scale-100', 'opacity-100');
            box.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
        }

        function openUlasanModal(peminjamanId, bukuJudul) {
            const modal = document.getElementById('ulasanModal');
            const box = document.getElementById('ulasanBox');
            document.getElementById('bukuJudulUlasan').textContent = bukuJudul;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                box.classList.remove('scale-90', 'opacity-0');
                box.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeUlasanModal() {
            const modal = document.getElementById('ulasanModal');
            const box = document.getElementById('ulasanBox');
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
            
            // Drag to scroll functionality
            const slider = document.querySelector('.table-scroll-container');
            if (slider) {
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
            }
        });
        
        // Fungsi print bukti dengan iframe
        function printBukti(url) {
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            document.body.appendChild(iframe);
            iframe.src = url;
            
            iframe.onload = function() {
                setTimeout(() => {
                    iframe.contentWindow.print();
                }, 500);
            };
        }
    </script>
</body>
</html>
