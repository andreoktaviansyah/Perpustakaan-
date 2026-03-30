<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('sidebar-collapsed');
    }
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
