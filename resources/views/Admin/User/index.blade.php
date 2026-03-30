<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola User - Admin</title>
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
        <!-- MAIN -->
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 w-1/3">
                        <button onclick="toggleSidebar()" class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div><h1 class="text-xl font-bold">Kelola User</h1><p class="text-gray-500 text-sm">Manajemen data user perpustakaan</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('admin.user.index') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari user..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Cari</button>
                        </form>
                    </div>
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                <img src="{{ asset('img/admin.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                <div class="text-left hidden sm:block"><p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p><p class="text-xs text-gray-500">Administrator</p></div>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                                <a href="{{ route('admin.profil.index') }}" class="dropdown-item">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Profil Saya</span>
                                </a>
                                <hr>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="button" onclick="openLogoutModal()" class="dropdown-item w-full text-left text-red-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span>Logout</span>
                                    </button>
                                    <div id="logoutModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 items-center justify-center">
                                        <div id="logoutBox" class="bg-white w-96 rounded-2xl p-6 shadow-2xl scale-90 opacity-0 transition-all duration-200">
                                            <div class="flex items-center gap-3 mb-4">
                                                <div class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-500 rounded-xl">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                    </svg>
                                                </div>
                                                <h2 class="text-lg font-semibold">Konfirmasi Logout</h2>
                                            </div>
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
                        <div><h2 class="text-lg font-semibold">Daftar User</h2><p class="text-sm text-gray-500 mt-1">Total {{ $users->total() }} user</p></div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Penalty</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Terdaftar</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($users as $index => $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $users->firstItem() + $index }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($user->foto && file_exists(public_path('storage/' . $user->foto)))
                                            <img src="{{ asset('storage/' . $user->foto) }}" class="w-12 h-12 rounded-full object-cover border-2 border-primary shadow-md" alt="{{ $user->name }}">
                                            @else
                                            <img src="{{ asset('img/user.png') }}" class="w-12 h-12 rounded-full object-cover border-2 border-gray-300 shadow-md" alt="{{ $user->name }}">
                                            @endif
                                            <div><p class="text-sm font-semibold text-gray-800">{{ $user->name }}</p><p class="text-xs text-gray-500">{{ ucfirst($user->role) }}</p></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if($user->role == 'admin')
                                        <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-lg font-semibold">Administrator</span>
                                        @elseif($user->role == 'petugas')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-lg font-semibold">Petugas</span>
                                        @else
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg font-semibold">User</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($user->is_active)
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-lg font-semibold flex items-center gap-1 w-fit">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Aktif
                                        </span>
                                        @else
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-lg font-semibold flex items-center gap-1 w-fit">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                            Nonaktif
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($user->role == 'user')
                                        <div class="flex items-center gap-2">
                                            @if($user->penalty_points > 0)
                                            <span class="px-3 py-1 {{ $user->penalty_points >= 10 ? 'bg-red-100 text-red-700' : ($user->penalty_points >= 7 ? 'bg-orange-100 text-orange-700' : ($user->penalty_points >= 4 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700')) }} text-xs rounded-lg font-semibold">
                                                {{ $user->penalty_points }} poin
                                            </span>
                                            @else
                                            <span class="text-sm text-gray-600">
                                                {{ $user->penalty_points }} poin
                                            </span>
                                            @endif
                                            @if($user->penalty_points > 0)
                                            <form action="{{ route('admin.user.reset-penalty', $user) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-200 rounded-lg transition text-xs" title="Reset Penalty" onclick="return confirm('Reset penalty untuk {{ $user->name }}?')">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                        @else
                                        <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <form action="{{ route('admin.user.toggle-status', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="p-2 {{ $user->is_active ? 'bg-orange-100 text-orange-600 hover:bg-orange-200' : 'bg-green-100 text-green-600 hover:bg-green-200' }} rounded-lg transition" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    @if($user->is_active)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                    @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    @endif
                                                </button>
                                            </form>
                                    <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="delete-form">@csrf @method('DELETE')<button type="button" onclick="confirmDelete(this, 'Hapus User?', 'Data user akan dihapus permanen dan tidak dapat dikembalikan!', 'User berhasil dihapus!')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500"><svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg><p class="text-lg font-semibold">Belum ada data user</p><p class="text-sm mt-1">User akan muncul setelah melakukan registrasi</p></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($users->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">{{ $users->links() }}</div>
                    @endif
                </div>
            </section>
        </main>
    </div>
    @include('Admin.Layouts.styles')
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}function openLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');modal.classList.remove('hidden');modal.classList.add('flex');setTimeout(()=>{box.classList.remove('scale-90','opacity-0');box.classList.add('scale-100','opacity-100')},10)}function closeLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');const dropdown=document.getElementById('profileDropdown');box.classList.remove('scale-100','opacity-100');box.classList.add('scale-90','opacity-0');setTimeout(()=>{modal.classList.add('hidden');modal.classList.remove('flex');dropdown.classList.add('hidden')},200)}function toggleProfileDropdown(){document.getElementById('profileDropdown').classList.toggle('hidden')}window.addEventListener('click',function(e){const dropdown=document.getElementById('profileDropdown');const button=e.target.closest('[onclick="toggleProfileDropdown()"]');if(!e.target.closest('#profileDropdown')&&!button){dropdown.classList.add('hidden')}})</script>
    
    <!-- SweetAlert Handler -->
    <script src="{{ asset('js/sweetalert-handler.js') }}"></script>

@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>
</html>
