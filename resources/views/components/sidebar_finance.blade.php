```html
<aside class="sidebar bg-light border-end vh-100 d-flex flex-column p-2">
    <!-- Tombol Tutup (untuk mobile) -->
    <button type="button" class="sidebar-close-btn btn btn-light d-lg-none align-self-end mb-2">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>

    <!-- Branding / Logo -->
    <div class="sidebar-brand d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom">
        <iconify-icon icon="mdi:shopping-outline" 
                      class="logo-animate text-primary" 
                      width="40" height="40"></iconify-icon>
        <span class="fw-semibold link-text">Jastiperly</span>
    </div>

    <!-- Menu -->
    <ul class="list-unstyled m-0 p-0 flex-grow-1">

        @if(Auth::user()->role === 'finance')
            <li class="mb-1">
                <a href="{{ route('finance.index') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index') ? 'active' : '' }}">
                    <span class="icon-circle bg-primary text-white"><i class="ri-dashboard-line"></i></span>
                    <span class="link-text">Dashboard</span>
                </a>
            </li>

            <li class="mb-1">
                <a href="{{ route('finance.index2') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index2') ? 'active' : '' }}">
                    <span class="icon-circle bg-success text-white"><i class="ri-exchange-dollar-line"></i></span>
                    <span class="link-text">Transaksi</span>
                </a>
            </li>

            <li class="mb-1">
                <a href="{{ route('finance.index3') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index3') ? 'active' : '' }}">
                    <span class="icon-circle bg-info text-white"><i class="ri-plane-line"></i></span>
                    <span class="link-text">Traveler</span>
                </a>
            </li>

            <li class="mb-1">
                <a href="{{ route('finance.index4') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index4') ? 'active' : '' }}">
                    <span class="icon-circle bg-warning text-white"><i class="ri-user-3-line"></i></span>
                    <span class="link-text">Penitip</span>
                </a>
            </li>

            <li class="mb-1">
                <a href="{{ route('finance.index5') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index5') ? 'active' : '' }}">
                    <span class="icon-circle bg-danger text-white"><i class="ri-refund-line"></i></span>
                    <span class="link-text">Refund</span>
                </a>
            </li>

            <li class="mb-1">
                <a href="{{ route('finance.index6') }}" 
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded sidebar-link {{ request()->routeIs('finance.index6') ? 'active' : '' }}">
                    <span class="icon-circle bg-purple text-white"><i class="ri-settings-3-line"></i></span>
                    <span class="link-text">Pengaturan</span>
                </a>
            </li>
        @endif
    </ul>
</aside>

<!-- ================= STYLE ================= -->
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

/* Logo Animation */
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
</style>

<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const sidebarCloseBtn = document.querySelector(".sidebar-close-btn");

    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener("click", () => {
            body.classList.toggle("sidebar-collapsed");
        });
    }
});
</script>
```
