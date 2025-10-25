<aside class="sidebar bg-light border-end vh-100 d-flex flex-column p-2">
    <!-- Branding / Profile -->
    <div class="sidebar-brand d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom">
        <iconify-icon icon="mdi:shopping-outline" 
                      class="logo-animate text-primary" 
                      width="40" height="40"></iconify-icon>
        <span class="fw-semibold link-text">Jastiperly</span>
    </div>

    <style>
    @keyframes pulse {
        0% { transform: scale(1); color: #2563eb; }
        50% { transform: scale(1.15); color: #1d4ed8; }
        100% { transform: scale(1); color: #2563eb; }
    }
    .logo-animate {
        animation: pulse 2.5s infinite ease-in-out;
        transition: transform 0.4s ease;
    }
    .sidebar-brand:hover .logo-animate {
        transform: rotate(15deg) scale(1.2);
    }
    </style>

    <!-- Menu -->
    <ul class="list-unstyled m-0 p-0 flex-grow-1">
        <li class="mb-1">
            <a href="{{ route(Auth::user()->role . '.dashboard') }}" 
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs(Auth::user()->role.'.dashboard') ? 'active' : '' }}">
                <span class="icon-circle bg-primary text-white"><i class="ri-dashboard-line"></i></span>
                <span class="link-text">Dashboard</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route(Auth::user()->role . '.users.index') }}" 
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs(Auth::user()->role.'.users.*') ? 'active' : '' }}">
                <span class="icon-circle bg-warning text-white"><i class="ri-user-3-line"></i></span>
                <span class="link-text">Manajemen Pengguna</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route(Auth::user()->role . '.products.index') }}" 
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs(Auth::user()->role.'.products*') ? 'active' : '' }}">
                <span class="icon-circle bg-info text-white"><i class="ri-shopping-bag-line"></i></span>
                <span class="link-text">Manajemen Produk</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route(Auth::user()->role . '.transactions.index') }}" 
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs(Auth::user()->role.'.transactions*') ? 'active' : '' }}">
                <span class="icon-circle bg-danger text-white"><i class="ri-exchange-dollar-line"></i></span>
                <span class="link-text">Transaksi</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('superadmin.refunds.index') }}" 
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('superadmin.refunds*') ? 'active' : '' }}">
                <span class="icon-circle bg-danger text-white"><i class="ri-refund-line"></i></span>
                <span class="link-text">Refund</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('superadmin.viewProfile') }}"
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}">
                <span class="icon-circle bg-purple text-white"><i class="ri-settings-3-line"></i></span>
                <span class="link-text">Pengaturan</span>
            </a>
        </li>

        <!-- ♻️ Recycle Bin -->
        <li class="mb-1 mt-3">
            <a href="{{ route('superadmin.recyclebin.index') }}"
               class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link recycle-link {{ request()->routeIs('superadmin.recyclebin*') ? 'active' : '' }}">
                <span class="icon-circle bg-success text-white"><i class="ri-recycle-line"></i></span>
                <span class="link-text">Recycle Bin</span>
            </a>
        </li>
    </ul>
</aside>

<style>
/* Sidebar Layout */
.sidebar {
    width: 240px;
    transition: width 0.3s ease, left 0.3s ease;
    background: #fff;
}
body.sidebar-collapsed .sidebar {
    width: 70px;
}

/* Mobile Overlay */
@media (max-width: 991px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: -240px;
        height: 100%;
        z-index: 1050;
        box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }
    body.sidebar-collapsed .sidebar {
        left: 0;
    }
}

/* Link Text Animation */
.sidebar .link-text {
    transition: opacity 0.3s ease, margin 0.3s ease;
}
body.sidebar-collapsed .sidebar .link-text {
    opacity: 0;
    margin-left: -12px;
    pointer-events: none;
}

/* Icon Circle */
.icon-circle {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    font-size: 18px;
    flex-shrink: 0;
    line-height: 1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
}

/* Sidebar Link */
.sidebar-link {
    color: #495057;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
}
.sidebar-link:hover {
    background-color: rgba(13, 110, 253, 0.08);
    color: #0d6efd;
    padding-left: 1.6rem;
    box-shadow: inset 3px 0 0 #0d6efd;
}
.sidebar-link.active {
    background: linear-gradient(90deg, #0d6efd, #0b5ed7);
    color: #fff;
    font-weight: 600;
    box-shadow: 0 3px 6px rgba(13, 110, 253, 0.3);
}

/* 💚 Recycle Bin Special Effect */
.recycle-link:hover {
    background-color: rgba(16, 185, 129, 0.12) !important;
    color: #059669 !important;
    box-shadow: inset 3px 0 0 #10b981 !important;
}
.recycle-link.active {
    background: linear-gradient(90deg, #10b981, #059669) !important;
    color: #fff !important;
    box-shadow: 0 3px 6px rgba(16, 185, 129, 0.3) !important;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const navToggle = document.querySelector(".sidebar-toggle");
    const sidebarToggle = document.getElementById("sidebarToggle");

    if (navToggle) {
        navToggle.addEventListener("click", () => {
            body.classList.toggle("sidebar-collapsed");
        });
    }
    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", () => {
            body.classList.toggle("sidebar-collapsed");
        });
    }
});
</script>
