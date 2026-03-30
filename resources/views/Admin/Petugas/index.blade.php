<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - Admin</title>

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

            <!-- HEADER -->
            <header class="bg-white px-8 py-4 border-b shrink-0">
                <div class="flex items-center justify-between">

                    <!-- KIRI -->
                    <div class="flex items-center gap-4 w-1/3">

                        <button onclick="toggleSidebar()"
                            class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>

                        <div>
                            <h1 class="text-xl font-bold">Kelola Petugas</h1>
                            <p class="text-gray-500 text-sm">Manajemen petugas buku perpustakaan</p>
                        </div>

                    </div>

                    <!-- TENGAH -->
                    <div class="w-1/3 flex justify-center">
                        <form action="{{ route('admin.petugas.index') }}" method="GET" class="flex items-center gap-3 w-full max-w-md">
                            <div class="relative flex-1">
                                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari petugas..."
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

                                <img src="{{ asset('img/admin.png') }}"
                                    class="w-9 h-9 rounded-full border border-gray-300">

                                <div class="text-left hidden sm:block">
                                    <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">Administrator</p>
                                </div>

                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>

                            <!-- DROPDOWN -->
                            <div id="profileDropdown"
                                class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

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
    <section class="flex-1 p-8 overflow-auto">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            
            <!-- HEADER TABLE -->
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Daftar Petugas</h2>
                    <p class="text-sm text-gray-500 mt-1">Total {{ $petugas->total() }} petugas</p>
                </div>
                <a href="{{ route('admin.petugas.create') }}" 
                   class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-xl hover:bg-primaryDark transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Petugas</span>
                </a>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Terdaftar</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($petugas as $index => $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $petugas->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($p->foto && file_exists(public_path('storage/' . $p->foto)))
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="w-12 h-12 rounded-full object-cover border-2 border-primary shadow-md" alt="{{ $p->name }}">
                                    @else
                                    <img src="{{ asset('img/petugas.png') }}" class="w-12 h-12 rounded-full object-cover border-2 border-gray-300 shadow-md" alt="{{ $p->name }}">
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">{{ $p->name }}</p>
                                        <p class="text-xs text-gray-500">Petugas</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $p->email }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2" id="status-{{ $p->id }}">
                                    @if($p->isOnline())
                                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                    <span class="text-sm text-green-600 font-medium">Online</span>
                                    @else
                                    <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                    <span class="text-sm text-gray-500">Offline</span>
                                    @if($p->last_activity)
                                    <p class="text-xs text-gray-400 mt-1">{{ $p->last_activity->diffForHumans() }}</p>
                                    @endif
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $p->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.petugas.edit', $p) }}" 
                                       class="p-2 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-200 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.petugas.destroy', $p) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this, 'Hapus Petugas?', 'Data petugas akan dihapus permanen dan tidak dapat dikembalikan!')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="text-lg font-semibold">Belum ada data petugas</p>
                                <p class="text-sm mt-1">Klik tombol "Tambah Petugas" untuk menambahkan petugas baru</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if($petugas->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $petugas->links() }}
            </div>
            @endif

        </div>

    </section>
    </main>
    </div>

    @include('Admin.Layouts.styles')

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('sidebar-collapsed');
        }

        // Real-time status update
        let previousStatus = {};

        function updatePetugasStatus() {
            fetch('{{ route("admin.petugas.status") }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                data.forEach(petugas => {
                    const statusElement = document.getElementById(`status-${petugas.id}`);
                    if (statusElement) {
                        const wasOnline = previousStatus[petugas.id];
                        const isNowOnline = petugas.is_online;
                        
                        // Tampilkan notifikasi jika status berubah
                        if (wasOnline !== undefined && wasOnline !== isNowOnline) {
                            statusElement.classList.add('animate-pulse');
                            setTimeout(() => {
                                statusElement.classList.remove('animate-pulse');
                            }, 2000);
                            showStatusNotification(petugas.name, isNowOnline);
                        }
                        
                        // Update tampilan status
                        if (petugas.is_online) {
                            statusElement.innerHTML = `
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-sm text-green-600 font-medium">Online</span>
                            `;
                        } else {
                            const lastActivity = petugas.last_activity ? 
                                `<span class="text-xs text-gray-400 ml-2">${petugas.last_activity}</span>` : '';
                            statusElement.innerHTML = `
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <span class="text-sm text-gray-500">Offline</span>
                                ${lastActivity}
                            `;
                        }
                        
                        previousStatus[petugas.id] = isNowOnline;
                    }
                });
            })
            .catch(error => {
                console.error('Error updating status:', error);
            });
        }

        function showStatusNotification(name, isOnline) {
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-4 py-3 rounded-xl shadow-lg text-white text-sm transition-all duration-300 transform translate-x-0 ${isOnline ? 'bg-green-500' : 'bg-gray-500'}`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 ${isOnline ? 'bg-green-200' : 'bg-gray-200'} rounded-full animate-pulse"></div>
                    <span class="font-medium">${name} sekarang ${isOnline ? 'online' : 'offline'}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Fade out dan remove
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Update status setiap 3 detik
        setInterval(updatePetugasStatus, 3000);
        
        // Update saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updatePetugasStatus();
        });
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

    <!-- SweetAlert Handler -->
    <script src="{{ asset('js/sweetalert-handler.js') }}"></script>

@include('Admin.Layouts.notification')
@include('Admin.Layouts.notification-pengembalian')

</body>

</html>


