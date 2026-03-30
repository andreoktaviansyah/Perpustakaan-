<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil - Petugas</title>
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
                        <div><h1 class="text-xl font-bold">Profil</h1><p class="text-gray-500 text-sm">Kelola profil Petugas dan petugas</p></div>
                    </div>
                    <div class="w-1/3 flex justify-center"></div>
                    <div class="w-1/3 flex justify-end">
                        <div class="relative">
                            <button onclick="toggleProfileDropdown()" class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">
                                @if($petugas->foto && file_exists(public_path('storage/' . $petugas->foto)))
                                <img src="{{ asset('storage/' . $petugas->foto) }}" class="w-9 h-9 rounded-full border border-gray-300 object-cover">
                                @else
                                <img src="{{ asset('img/Petugas.png') }}" class="w-9 h-9 rounded-full border border-gray-300">
                                @endif
                                <div class="text-left hidden sm:block"><p class="text-sm font-semibold leading-tight">{{ $petugas->name }}</p><p class="text-xs text-gray-500">{{ ucfirst($petugas->role) }}</p></div>
                                <i class="ri-arrow-down-s-line text-lg"></i>
                            </button>
                            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                                <a href="{{ route('petugas.profil.index') }}" class="dropdown-item"><i class="ri-user-line"></i><span>Profil Saya</span></a>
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
                
                <div class="max-w-6xl mx-auto space-y-8">
                    <!-- PROFIL Petugas -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-primary/5 to-primaryDark/5">
                            <h2 class="text-lg font-semibold">Profil Petugas</h2>
                            <p class="text-sm text-gray-500 mt-1">Update informasi profil dan foto Anda</p>
                        </div>
                        <form action="{{ route('petugas.profil.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
                            @csrf
                            @method('PUT')
                            <div class="flex flex-col items-center mb-6">
                                <div class="relative">
                                    @if($petugas->foto && file_exists(public_path('storage/' . $petugas->foto)))
                                    <img id="preview-Petugas" src="{{ asset('storage/' . $petugas->foto) }}" class="w-32 h-32 rounded-full object-cover border-4 border-primary shadow-lg">
                                    @else
                                    <img id="preview-Petugas" src="{{ asset('img/Petugas.png') }}" class="w-32 h-32 rounded-full object-cover border-4 border-primary shadow-lg">
                                    @endif
                                    <label for="foto-Petugas" class="absolute bottom-0 right-0 bg-primary text-white p-2 rounded-full cursor-pointer hover:bg-primaryDark transition shadow-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </label>
                                    <input type="file" id="foto-Petugas" name="foto" class="hidden" accept="image/*" onchange="previewImage(event, 'preview-Petugas')">
                                </div>
                                <p class="text-sm text-gray-500 mt-3">Klik icon kamera untuk mengubah foto</p>
                                @error('foto')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $petugas->name) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" required>
                                    @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $petugas->email) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" required>
                                    @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                                    <input type="text" value="{{ ucfirst($petugas->role) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50" disabled>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Terdaftar Sejak</label>
                                    <input type="text" value="{{ $petugas->created_at->format('d F Y') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50" disabled>
                                </div>
                            </div>
                            <hr class="my-6">
                            <h3 class="text-md font-semibold mb-4">Ubah Password (Opsional)</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" name="password" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Kosongkan jika tidak ingin mengubah">
                                    @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Ulangi password baru">
                                </div>
                            </div>
                            <div class="flex justify-end gap-3 mt-6">
                                <a href="{{ route('dashboard.Petugas') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">Batal</a>
                                <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl hover:bg-primaryDark transition">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>

                    <!-- DAFTAR PETUGAS -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                            <h2 class="text-lg font-semibold">Kelola Profil Petugas</h2>
                            <p class="text-sm text-gray-500 mt-1">Edit informasi profil petugas yang terdaftar</p>
                        </div>
                        <div class="p-6">
                            @if($petugas->count() > 0)
                            <div class="space-y-6">
                                @foreach($petugas as $ptg)
                                <div class="border border-gray-200 rounded-xl overflow-hidden">
                                    <div class="px-6 py-3 bg-gradient-to-r from-indigo-50/50 to-purple-50/50 border-b border-gray-200">
                                        <h3 class="text-md font-semibold text-gray-800">Profil Petugas</h3>
                                    </div>
                                    <form action="{{ route('petugas.profil.updatePetugas', $ptg->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex flex-col items-center mb-6">
                                            <div class="relative">
                                                @if($ptg->foto && file_exists(public_path('storage/' . $ptg->foto)))
                                                <img id="preview-petugas-{{ $ptg->id }}" src="{{ asset('storage/' . $ptg->foto) }}" class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500 shadow-lg">
                                                @else
                                                <img id="preview-petugas-{{ $ptg->id }}" src="{{ asset('img/petugas.png') }}" class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500 shadow-lg">
                                                @endif
                                                <label for="foto-petugas-{{ $ptg->id }}" class="absolute bottom-0 right-0 bg-indigo-500 text-white p-2 rounded-full cursor-pointer hover:bg-indigo-600 transition shadow-lg">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                </label>
                                                <input type="file" id="foto-petugas-{{ $ptg->id }}" name="foto" class="hidden" accept="image/*" onchange="previewImage(event, 'preview-petugas-{{ $ptg->id }}')">
                                            </div>
                                            <p class="text-sm text-gray-500 mt-3">Klik icon kamera untuk mengubah foto</p>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                                <input type="text" name="name" value="{{ $ptg->name }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                                <input type="email" name="email" value="{{ $ptg->email }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                                                <input type="text" value="{{ ucfirst($ptg->role) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50" disabled>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Terdaftar Sejak</label>
                                                <input type="text" value="{{ $ptg->created_at->format('d F Y') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50" disabled>
                                            </div>
                                        </div>
                                        <hr class="my-6">
                                        <h3 class="text-md font-semibold mb-4">Ubah Password (Opsional)</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                                                <input type="password" name="password" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Kosongkan jika tidak ingin mengubah">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                                <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Ulangi password baru">
                                            </div>
                                        </div>
                                        <div class="flex justify-end gap-3 mt-6">
                                            <a href="{{ route('dashboard.Petugas') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">Batal</a>
                                            <button type="submit" class="px-6 py-3 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-gray-500">Belum ada petugas yang terdaftar</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    @include('Petugas.Layouts.styles')
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}function openLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');modal.classList.remove('hidden');modal.classList.add('flex');setTimeout(()=>{box.classList.remove('scale-90','opacity-0');box.classList.add('scale-100','opacity-100')},10)}function closeLogoutModal(){const modal=document.getElementById('logoutModal');const box=document.getElementById('logoutBox');const dropdown=document.getElementById('profileDropdown');box.classList.remove('scale-100','opacity-100');box.classList.add('scale-90','opacity-0');setTimeout(()=>{modal.classList.add('hidden');modal.classList.remove('flex');dropdown.classList.add('hidden')},200)}function toggleProfileDropdown(){document.getElementById('profileDropdown').classList.toggle('hidden')}window.addEventListener('click',function(e){const dropdown=document.getElementById('profileDropdown');const button=e.target.closest('[onclick="toggleProfileDropdown()"]');if(!e.target.closest('#profileDropdown')&&!button){dropdown.classList.add('hidden')}});function previewImage(event,previewId){const preview=document.getElementById(previewId);const file=event.target.files[0];if(file){const reader=new FileReader();reader.onload=function(e){preview.src=e.target.result};reader.readAsDataURL(file)}}</script>
@include('Petugas.Layouts.notification')
@include('Petugas.Layouts.notification-pengembalian')

</body>
</html>


