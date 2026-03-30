<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Admin</title>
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
        
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            @include('Admin.Layouts.header', ['title' => 'Profil', 'subtitle' => 'Kelola profil admin dan petugas'])
            
            <section class="flex-1 p-8 overflow-auto">
                @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                
                <!-- LAYOUT 2 KOLOM -->
                <div class="max-w-7xl mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <!-- KOLOM KIRI: Edit Password -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-0">
                                <div class="px-6 py-4 border-b border-gray-100">
                                    <h2 class="text-lg font-semibold">Edit Password</h2>
                                </div>
                                <form action="{{ route('admin.profil.updatePassword') }}" method="POST" class="p-6">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Foto Profile -->
                                    <div class="flex flex-col items-center mb-6">
                                        @if($admin->foto && file_exists(public_path('storage/' . $admin->foto)))
                                        <img src="{{ asset('storage/' . $admin->foto) }}" class="w-24 h-24 rounded-full object-cover border-4 border-primary shadow-lg">
                                        @else
                                        <img src="{{ asset('img/admin.png') }}" class="w-24 h-24 rounded-full object-cover border-4 border-primary shadow-lg">
                                        @endif
                                        <p class="text-sm font-semibold mt-3">{{ $admin->name }}</p>
                                        <p class="text-xs text-gray-500">{{ ucfirst($admin->role) }}</p>
                                    </div>
                                    
                                    <!-- Password Fields -->
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password Saat Ini</label>
                                            <div class="relative">
                                                <i class="ri-lock-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                <input type="password" name="current_password" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Password Saat Ini">
                                            </div>
                                            @error('current_password')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                                            <div class="relative">
                                                <i class="ri-lock-password-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                <input type="password" name="password" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Password Baru">
                                            </div>
                                            @error('password')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                            <div class="relative">
                                                <i class="ri-lock-password-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                                <input type="password" name="password_confirmation" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Konfirmasi Password">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-3 mt-6">
                                        <button type="submit" class="flex-1 px-4 py-3 bg-primary text-white rounded-xl hover:bg-primaryDark transition font-semibold">Perbarui</button>
                                        <button type="button" onclick="this.form.reset()" class="px-4 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- KOLOM KANAN: Edit Profile -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 border-b border-gray-100">
                                    <h2 class="text-lg font-semibold">Edit Profile</h2>
                                </div>
                                <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                            <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" required>
                                            @error('name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama User</label>
                                            <input type="text" value="{{ $admin->username ?? $admin->email }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50" disabled>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                            <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" required>
                                            @error('email')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto</label>
                                            <div class="flex items-center gap-4">
                                                @if($admin->foto && file_exists(public_path('storage/' . $admin->foto)))
                                                <img id="preview-admin" src="{{ asset('storage/' . $admin->foto) }}" class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
                                                @else
                                                <img id="preview-admin" src="{{ asset('img/admin.png') }}" class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
                                                @endif
                                                <div class="flex-1">
                                                    <input type="file" id="foto-admin" name="foto" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primaryDark" accept="image/*" onchange="previewImage(event, 'preview-admin')">
                                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 2MB)</p>
                                                </div>
                                            </div>
                                            @error('foto')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-3 mt-6">
                                        <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl hover:bg-primaryDark transition font-semibold">Simpan Perubahan</button>
                                        <a href="{{ route('dashboard.admin') }}" class="px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">Batal</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
        </main>
    </div>
    
    @include('Admin.Layouts.styles')
    <script>
        function toggleSidebar(){document.getElementById('sidebar').classList.toggle('sidebar-collapsed')}
        function previewImage(event,previewId){const preview=document.getElementById(previewId);const file=event.target.files[0];if(file){const reader=new FileReader();reader.onload=function(e){preview.src=e.target.result};reader.readAsDataURL(file)}}
    </script>
    @include('Admin.Layouts.notification')
    @include('Admin.Layouts.notification-pengembalian')
</body>
</html>
