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

    .submenu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        color: rgba(255, 255, 255, .85);
        transition: all .2s ease;
    }

    .submenu-item:hover {
        background: rgba(255, 255, 255, .1);
        color: white;
        transform: translateX(2px);
    }

    .submenu-item.active {
        background: rgba(255, 255, 255, .15);
        color: white;
        font-weight: 600;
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

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        transition: background .2s ease;
        cursor: pointer;
    }

    .dropdown-item:hover {
        background: #f3f4f6;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            max-height: 0;
        }
        to {
            opacity: 1;
            max-height: 200px;
        }
    }
</style>


@include('Admin.Layouts.notification')

<!-- MODAL PILIH ROLE PROFIL -->
<div id="modalPilihRole" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-[999] flex items-center justify-center p-4">
    <div id="modalPilihRoleBox" class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 scale-90 opacity-0 transition-all duration-200">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Pilih Profil</h2>
            <p class="text-sm text-gray-500 mt-1">Pilih role yang ingin Anda edit</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <!-- Admin -->
            <a href="{{ route('admin.profil.index') }}?role=admin"
               class="flex flex-col items-center gap-3 p-6 border-2 border-gray-200 rounded-2xl hover:border-primary hover:bg-primary/5 transition-all group cursor-pointer">
                <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-gray-200 group-hover:border-primary transition">
                    @php $authUser = auth()->user(); @endphp
                    @if($authUser->foto && file_exists(public_path('storage/' . $authUser->foto)))
                    <img src="{{ asset('storage/' . $authUser->foto) }}" class="w-full h-full object-cover">
                    @else
                    <img src="{{ asset('img/admin.png') }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800 text-sm group-hover:text-primary transition">{{ $authUser->name }}</p>
                    <span class="inline-block mt-1 px-3 py-0.5 bg-primary/10 text-primary text-xs rounded-full font-medium">Administrator</span>
                </div>
            </a>

            <!-- Petugas -->
            @php $firstPetugas = \App\Models\User::where('role', 'petugas')->first(); @endphp
            @if($firstPetugas)
            <a href="{{ route('admin.profil.index') }}?role=petugas"
               class="flex flex-col items-center gap-3 p-6 border-2 border-gray-200 rounded-2xl hover:border-indigo-500 hover:bg-indigo-50 transition-all group cursor-pointer">
                <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-gray-200 group-hover:border-indigo-500 transition">
                    @if($firstPetugas->foto && file_exists(public_path('storage/' . $firstPetugas->foto)))
                    <img src="{{ asset('storage/' . $firstPetugas->foto) }}" class="w-full h-full object-cover">
                    @else
                    <img src="{{ asset('img/petugas.png') }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800 text-sm group-hover:text-indigo-600 transition">Petugas</p>
                    <span class="inline-block mt-1 px-3 py-0.5 bg-indigo-100 text-indigo-600 text-xs rounded-full font-medium">Petugas</span>
                </div>
            </a>
            @endif
        </div>

        <button onclick="closePilihRole()" class="w-full mt-4 py-2.5 text-sm text-gray-500 hover:text-gray-700 transition">Batal</button>
    </div>
</div>

<script>
function openPilihRole() {
    const modal = document.getElementById('modalPilihRole');
    const box = document.getElementById('modalPilihRoleBox');
    modal.classList.remove('hidden');
    setTimeout(() => {
        box.classList.remove('scale-90', 'opacity-0');
        box.classList.add('scale-100', 'opacity-100');
    }, 10);
}
function closePilihRole() {
    const modal = document.getElementById('modalPilihRole');
    const box = document.getElementById('modalPilihRoleBox');
    box.classList.remove('scale-100', 'opacity-100');
    box.classList.add('scale-90', 'opacity-0');
    setTimeout(() => modal.classList.add('hidden'), 200);
}
document.getElementById('modalPilihRole').addEventListener('click', function(e) {
    if (e.target === this) closePilihRole();
});
</script>
