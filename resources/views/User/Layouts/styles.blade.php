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

    /* Stat Card Styles */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 18px;
        border: 1px solid #e5e7eb;
        transition: .25s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px rgba(0, 0, 0, .08);
    }

    .stat-card p {
        margin-top: 10px;
        font-size: 13px;
        color: #6b7280;
    }

    .stat-card h2 {
        font-size: 28px;
        font-weight: 700;
    }

    .stat-card .icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dropdown-item {
        display: flex;
        gap: 10px;
        padding: 12px 16px;
        transition: background .2s ease;
    }

    .dropdown-item:hover {
        background: #f3f4f6;
    }
</style>
