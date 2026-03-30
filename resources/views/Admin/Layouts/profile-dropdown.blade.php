<div class="relative">
    <button onclick="toggleProfileDropdown()"
        class="flex items-center gap-3 bg-white hover:bg-gray-50 px-3 py-2 rounded-xl border border-gray-200 transition">

        @if(Auth::user()->foto && file_exists(public_path('storage/' . Auth::user()->foto)))
        <img src="{{ asset('storage/' . Auth::user()->foto) }}"
            class="w-9 h-9 rounded-full border border-gray-300 object-cover">
        @else
        <img src="{{ asset('img/admin.png') }}"
            class="w-9 h-9 rounded-full border border-gray-300">
        @endif

        <div class="text-left hidden sm:block">
            <p class="text-sm font-semibold leading-tight">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
        </div>

        <i class="ri-arrow-down-s-line text-lg"></i>
    </button>

    <!-- DROPDOWN -->
    <div id="profileDropdown"
        class="hidden absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50">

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
                        <button type="submit"
                            class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition">
                            Ya, Logout
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

