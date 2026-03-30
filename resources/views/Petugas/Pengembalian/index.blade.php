<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Pengembalian - Petugas</title>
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
                        <div><h1 class="text-xl font-bold">Kelola Pengembalian</h1><p class="text-gray-500 text-sm">Manajemen pengembalian buku</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('petugas.pengembalian.index') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1"><i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pengembalian..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"></div>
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
                        <div><h2 class="text-lg font-semibold">Daftar Pengembalian</h2><p class="text-sm text-gray-500 mt-1">Total {{ $pengembalian->total() }} data</p></div>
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
                                @forelse($pengembalian as $index => $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $pengembalian->firstItem() + $index }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-800">{{ $item->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm font-semibold text-gray-800 truncate" title="{{ $item->buku->judul }}">{{ $item->buku->judul }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $item->buku->penulis }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->deadline->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $item->tanggal_pengembalian ? $item->tanggal_pengembalian->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->status == 'dipinjam')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">Dipinjam</span>
                                        @elseif($item->status == 'menunggu_pengembalian')
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">Menunggu Approval</span>
                                        @else
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-lg font-semibold inline-block whitespace-nowrap">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->status == 'dikembalikan')
                                            @php
                                                $hariTerlambat = 0;
                                                if ($item->tanggal_pengembalian && $item->deadline) {
                                                    $tanggalKembali = \Carbon\Carbon::parse($item->tanggal_pengembalian)->startOfDay();
                                                    $deadline = \Carbon\Carbon::parse($item->deadline)->startOfDay();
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
                                        @elseif(($item->status == 'dipinjam' || $item->status == 'menunggu_pengembalian') && isset($item->estimasi_penalty) && $item->estimasi_penalty > 0)
                                        <span class="text-sm font-semibold text-orange-600" title="Estimasi penalty jika dikembalikan hari ini">~{{ $item->estimasi_penalty }} poin</span>
                                        @else
                                        <span class="text-sm text-gray-600">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($item->status == 'menunggu_pengembalian')
                                            <form action="{{ route('petugas.pengembalian.process', $item) }}" method="POST" class="approve-form">
                                                @csrf
                                                <button type="button" onclick="confirmApproveReturn(this)" class="p-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition" title="Approve Pengembalian">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                            @else
                                            <span class="text-xs text-gray-400">-</span>
                                            @endif
                                            <form action="{{ route('petugas.pengembalian.destroy', $item) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete(this, 'Hapus Pengembalian?', 'Data pengembalian akan dihapus permanen!')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="9" class="px-6 py-12 text-center text-gray-500"><svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg><p class="text-lg font-semibold">Belum ada data pengembalian</p><p class="text-sm mt-1">Data pengembalian akan muncul di sini</p></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="px-6 py-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Menampilkan <span class="font-semibold">{{ $pengembalian->firstItem() ?? 0 }}</span> 
                                sampai <span class="font-semibold">{{ $pengembalian->lastItem() ?? 0 }}</span> 
                                dari <span class="font-semibold">{{ $pengembalian->total() }}</span> data
                            </div>
                            
                            @if($pengembalian->hasPages() || $pengembalian->total() > 0)
                            <nav class="flex items-center gap-1">
                                {{-- Previous Button --}}
                                @if ($pengembalian->onFirstPage())
                                    <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </span>
                                @else
                                    <a href="{{ $pengembalian->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </a>
                                @endif

                                {{-- Page Numbers --}}
                                @for ($i = 1; $i <= $pengembalian->lastPage(); $i++)
                                    @if($i == $pengembalian->currentPage())
                                        <span class="px-4 py-2 text-sm text-white bg-primary rounded-lg font-semibold">
                                            {{ $i }}
                                        </span>
                                    @else
                                        <a href="{{ $pengembalian->url($i) }}" class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            {{ $i }}
                                        </a>
                                    @endif
                                @endfor

                                {{-- Next Button --}}
                                @if ($pengembalian->hasMorePages())
                                    <a href="{{ $pengembalian->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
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
        
        // Fungsi konfirmasi approve pengembalian
        function confirmApproveReturn(button) {
            Swal.fire({
                title: 'Approve Pengembalian?',
                text: 'Pengembalian akan disetujui dan stok buku akan bertambah',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0f9d8a',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Approve!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    sessionStorage.setItem('pengembalian_success', 'Pengembalian berhasil diapprove!');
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

