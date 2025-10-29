<aside class="sidebar vh-100 d-flex flex-column p-3">
    <!-- Branding / Logo -->
    <div class="sidebar-brand d-flex align-items-center gap-2 px-3 py-3 mb-4 border-bottom">
        <iconify-icon icon="mdi:shopping-outline" 
                      class="logo-animate text-primary" 
                      width="38" height="38"></iconify-icon>
        <span class="fw-semibold sidebar-title fs-5">Jastiperly</span>
    </div>

    <!-- Menu -->
    <ul class="list-unstyled m-0 p-0 flex-grow-1">
        <li class="mb-1">
            <a href="{{ route('admin.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <i class="ri-dashboard-line"></i> <span>Dashboard</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('admin.users.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="ri-user-3-line"></i> <span>Manajemen Pelanggan</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('admin.transaksi.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
                <i class="ri-exchange-dollar-line"></i> <span>Transaksi</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('admin.products.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <i class="ri-shopping-bag-line"></i> <span>Manajemen Produk</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="{{ route('admin.settings.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="ri-settings-3-line"></i> <span>Pengaturan</span>
            </a>
        </li>
    </ul>
</aside>

<!-- ================= STYLE (SAMA DENGAN SUPERADMIN) ================= -->
<style>
/* 🌗 Sidebar Adaptif (Light + Dark Mode) */
.sidebar {
    width: 250px;
    background: linear-gradient(180deg, #eef2ff 0%, #c7d2fe 100%);
    color: #1e293b;
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

/* 🌙 Mode Gelap */
body[data-theme="dark"] .sidebar {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
    color: #e2e8f0;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.4);
}

/* Sidebar Brand */
.sidebar-brand {
    border-color: rgba(0,0,0,0.05) !important;
}
body[data-theme="dark"] .sidebar-brand {
    border-color: rgba(255,255,255,0.1) !important;
}

/* Teks Judul */
.sidebar-title {
    color: #1e293b;
}
body[data-theme="dark"] .sidebar-title {
    color: #f8fafc;
}

/* Link */
.sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #334155;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.25s ease;
}
body[data-theme="dark"] .sidebar-link {
    color: #cbd5e1;
}

/* Hover */
.sidebar-link:hover {
    background: rgba(59, 130, 246, 0.15);
    color: #1d4ed8;
    transform: translateX(4px);
}
body[data-theme="dark"] .sidebar-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
}

/* Aktif */
.sidebar-link.active {
    background: linear-gradient(90deg, #2563eb, #3b82f6);
    color: #fff !important;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}

/* Ikon */
.sidebar-link i {
    font-size: 1.2rem;
}

/* Animasi Logo */
.logo-animate {
    transition: transform 0.3s ease, filter 0.3s ease;
}
.logo-animate:hover {
    transform: rotate(10deg) scale(1.1);
    filter: brightness(1.2);
}

/* 📱 Responsif */
@media (max-width: 991px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: -260px;
        height: 100%;
        z-index: 1050;
    }
    body.sidebar-collapsed .sidebar {
        left: 0;
    }
}
</style>
