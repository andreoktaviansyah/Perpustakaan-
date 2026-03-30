<!-- HEADER -->
<header class="bg-white px-8 py-4 border-b shrink-0 relative z-40">
    <div class="flex items-center justify-between">

        <!-- KIRI -->
        <div class="flex items-center gap-4">

            <button onclick="toggleSidebar()"
                class="bg-gray-100 hover:bg-gray-200 p-2 rounded-xl transition">
                <i class="ri-menu-2-line text-xl"></i>
            </button>

            <div>
                <h1 class="text-xl font-bold">{{ $title ?? 'Dashboard Admin' }}</h1>
                <p class="text-gray-500 text-sm">{{ $subtitle ?? 'Dashboard Admin' }}</p>
            </div>

        </div>

        <!-- KANAN -->
        <div class="flex justify-end">
            @include('Admin.Layouts.profile-dropdown')
        </div>

    </div>
</header>
