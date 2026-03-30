<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan - Admin</title>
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
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition"><i class="ri-menu-2-line text-xl"></i></button>
                        <div><h1 class="text-xl font-bold">Laporan</h1><p class="text-gray-500 text-sm">Cetak laporan data perpustakaan</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center"></div>
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                <img src="{{ asset('img/admin.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                <div class="text-left hidden sm:block"><p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p><p class="text-xs text-gray-500">Administrator</p></div>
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
                <div class="max-w-7xl mx-auto">
                    <!-- Header Section -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Laporan Perpustakaan</h2>
                        <p class="text-gray-500">Pilih jenis laporan yang ingin dicetak atau diunduh</p>
                    </div>

                    <!-- Modal Print Preview -->
                    <div id="printPreviewModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col">
                            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 shrink-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-primary rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800">Preview Cetak</h3>
                                        <p class="text-xs text-gray-500">Periksa laporan sebelum mencetak</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button onclick="triggerPrint()" class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition font-semibold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        Cetak
                                    </button>
                                    <button onclick="closePrintPreview()" class="p-2.5 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="flex-1 overflow-hidden rounded-b-2xl bg-gray-100 p-3">
                                <iframe id="printFrame" src="" class="w-full h-full rounded-xl border border-gray-200 bg-white"></iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Cards Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        
                        <!-- Card Laporan Buku -->
                        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:border-blue-200 transition-all duration-300">
                            <div class="p-6">
                                <!-- Header Card -->
                                <div class="flex items-start gap-4 mb-6">
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-1">Laporan Data Buku</h3>
                                        <p class="text-sm text-gray-500">Cetak semua data buku perpustakaan</p>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-6"></div>

                                <!-- Action Buttons -->
                                <div class="space-y-3">
                                    <button onclick="openPrintPreview('{{ route('admin.laporan.cetak-buku') }}')"
                                       class="flex items-center justify-center gap-3 w-full px-5 py-3.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md hover:shadow-lg group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        <span class="font-semibold">Cetak Langsung</span>
                                    </button>
                                    
                                    <a href="{{ route('admin.laporan.cetak-buku', ['format' => 'pdf']) }}" 
                                       class="flex items-center justify-center gap-2 px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all duration-300 border border-red-200 hover:border-red-300 group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="font-medium">PDF</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card Laporan Peminjaman -->
                        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:border-green-200 transition-all duration-300">
                            <div class="p-6">
                                <div class="flex items-start gap-4 mb-6">
                                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-200 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-1">Laporan Peminjaman</h3>
                                        <p class="text-sm text-gray-500">Cetak data peminjaman buku</p>
                                    </div>
                                </div>

                                <div class="h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-6"></div>

                                <div class="space-y-3">
                                    <button onclick="openPrintPreview('{{ route('admin.laporan.cetak-peminjaman') }}')"
                                       class="flex items-center justify-center gap-3 w-full px-5 py-3.5 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-md hover:shadow-lg group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        <span class="font-semibold">Cetak Langsung</span>
                                    </button>
                                    
                                    <a href="{{ route('admin.laporan.cetak-peminjaman', ['format' => 'pdf']) }}" 
                                       class="flex items-center justify-center gap-2 px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all duration-300 border border-red-200 hover:border-red-300 group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="font-medium">PDF</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card Laporan Pengembalian -->
                        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:border-purple-200 transition-all duration-300">
                            <div class="p-6">
                                <div class="flex items-start gap-4 mb-6">
                                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-200 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-1">Laporan Pengembalian</h3>
                                        <p class="text-sm text-gray-500">Cetak data pengembalian buku</p>
                                    </div>
                                </div>

                                <div class="h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-6"></div>

                                <div class="space-y-3">
                                    <button onclick="openPrintPreview('{{ route('admin.laporan.cetak-pengembalian') }}')"
                                       class="flex items-center justify-center gap-3 w-full px-5 py-3.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-xl hover:from-purple-700 hover:to-purple-800 transition-all duration-300 shadow-md hover:shadow-lg group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        <span class="font-semibold">Cetak Langsung</span>
                                    </button>
                                    
                                    <a href="{{ route('admin.laporan.cetak-pengembalian', ['format' => 'pdf']) }}" 
                                       class="flex items-center justify-center gap-2 px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all duration-300 border border-red-200 hover:border-red-300 group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="font-medium">PDF</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card Laporan User -->
                        <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:border-orange-200 transition-all duration-300">
                            <div class="p-6">
                                <div class="flex items-start gap-4 mb-6">
                                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-1">Laporan Data User</h3>
                                        <p class="text-sm text-gray-500">Cetak data anggota perpustakaan</p>
                                    </div>
                                </div>

                                <div class="h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-6"></div>

                                <div class="space-y-3">
                                    <button onclick="openPrintPreview('{{ route('admin.laporan.cetak-user') }}')"
                                       class="flex items-center justify-center gap-3 w-full px-5 py-3.5 bg-gradient-to-r from-orange-600 to-orange-700 text-white rounded-xl hover:from-orange-700 hover:to-orange-800 transition-all duration-300 shadow-md hover:shadow-lg group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                        <span class="font-semibold">Cetak Langsung</span>
                                    </button>
                                    
                                    <a href="{{ route('admin.laporan.cetak-user', ['format' => 'pdf']) }}" 
                                       class="flex items-center justify-center gap-2 px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all duration-300 border border-red-200 hover:border-red-300 group/btn">
                                        <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="font-medium">PDF</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>
    </div>
    @include('Admin.Layouts.styles')
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}function openLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');modal.classList.remove('hidden');modal.classList.add('flex');setTimeout(()=>{box.classList.remove('scale-90','opacity-0');box.classList.add('scale-100','opacity-100')},10)}function closeLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');const dropdown=document.getElementById('profileDropdown');box.classList.remove('scale-100','opacity-100');box.classList.add('scale-90','opacity-0');setTimeout(()=>{modal.classList.add('hidden');modal.classList.remove('flex');dropdown.classList.add('hidden')},200)}function toggleProfileDropdown(){document.getElementById('profileDropdown').classList.toggle('hidden')}window.addEventListener('click',function(e){const dropdown=document.getElementById('profileDropdown');const button=e.target.closest('[onclick="toggleProfileDropdown()"]');if(!e.target.closest('#profileDropdown')&&!button){dropdown.classList.add('hidden')}})

    function openPrintPreview(url) {
        const frame = document.getElementById('printFrame');
        frame.src = url;
        frame.onload = function() {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        };
    }
    </script>

    <!-- Hidden iframe untuk print -->
    <iframe id="printFrame" src="" style="display:none;"></iframe>
@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>
</html>
