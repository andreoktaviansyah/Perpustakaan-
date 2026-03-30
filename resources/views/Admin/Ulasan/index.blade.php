<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Ulasan - Admin</title>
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
        @include('Admin.Layouts.sidebar')
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition"><i class="ri-menu-2-line text-xl"></i></button>
                        <div><h1 class="text-xl font-bold">Kelola Ulasan</h1><p class="text-gray-500 text-sm">Manajemen ulasan buku dari user</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('admin.ulasan.index') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari ulasan..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Cari</button>
                        </form>
                    </div>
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
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div><h2 class="text-lg font-semibold">Daftar Ulasan</h2><p class="text-sm text-gray-500 mt-1">Total {{ $ulasans->total() }} ulasan</p></div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Buku</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Rating</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Ulasan</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($ulasans as $index => $ulasan)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $ulasans->firstItem() + $index }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-gray-800">{{ $ulasan->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $ulasan->user->email }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($ulasan->buku->cover && file_exists(public_path('storage/' . $ulasan->buku->cover)))
                                            <img src="{{ asset('storage/' . $ulasan->buku->cover) }}" class="w-20 h-28 object-cover rounded-lg border border-gray-200 shadow-sm" alt="{{ $ulasan->buku->judul }}">
                                            @else
                                            <div class="w-20 h-28 bg-gradient-to-br from-primary to-primaryDark rounded-lg flex items-center justify-center text-white font-bold text-base border border-gray-200 shadow-sm">
                                                {{ strtoupper(substr($ulasan->buku->judul, 0, 2)) }}
                                            </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800">{{ $ulasan->buku->judul }}</p>
                                                <p class="text-xs text-gray-500">{{ $ulasan->buku->penulis }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $ulasan->rating)
                                                <i class="ri-star-fill text-yellow-400"></i>
                                                @else
                                                <i class="ri-star-line text-gray-300"></i>
                                                @endif
                                            @endfor
                                            <span class="text-sm text-gray-600 ml-1">({{ $ulasan->rating }})</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-600 line-clamp-2">{{ $ulasan->ulasan }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $ulasan->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <form action="{{ route('admin.ulasan.destroy', $ulasan) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete(this, 'Hapus Ulasan?', 'Ulasan akan dihapus permanen dan tidak dapat dikembalikan!', 'Ulasan berhasil dihapus!')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition" title="Hapus">
                                                    <i class="ri-delete-bin-line text-base"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="ri-chat-3-line text-6xl text-gray-300 mb-4"></i>
                                            <p class="text-gray-500 text-lg font-semibold">Belum ada ulasan</p>
                                            <p class="text-gray-400 text-sm mt-1">Ulasan dari user akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($ulasans->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $ulasans->links() }}
                    </div>
                    @endif
                </div>
            </section>
        </main>
    </div>
    @include('Admin.Layouts.styles')
    
    <script>
        function toggleProfileDropdown() {
            document.getElementById('profileDropdown').classList.toggle('hidden');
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

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const button = e.target.closest('[onclick="toggleProfileDropdown()"]');
            if (!e.target.closest('#profileDropdown') && !button) {
                dropdown.classList.add('hidden');
            }
        });
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
        }
    </script>
    
    <!-- SweetAlert Handler -->
    <script src="{{ asset('js/sweetalert-handler.js') }}"></script>
</body>
</html>
