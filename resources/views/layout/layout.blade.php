<!DOCTYPE html>
<html lang="en">

<x-head />
@stack('styles')

<body class="bg-light" data-theme="light">

    @auth
        {{-- ===== Sidebar Area ===== --}}
        @if(Auth::user()->role === 'finance')
            @include('components.sidebar_finance')
        @elseif(Auth::user()->role === 'admin')
            @include('components.sidebar_admin')
        @elseif(Auth::user()->role === 'superadmin')
            @include('components.sidebar_superadmin')
        @endif
    @endauth

    {{-- ===== Main Wrapper ===== --}}
    <main class="dashboard-main">

        {{-- ===== Navbar Area ===== --}}
        @auth
            @if(Auth::user()->role === 'finance')
                @include('components.navbar_finance')
            @elseif(Auth::user()->role === 'admin')
                @include('components.navbar_admin')
            @elseif(Auth::user()->role === 'superadmin')
                @include('components.navbar_superadmin')
            @endif
        @endauth

        {{-- ===== Body Content ===== --}}
        <div class="dashboard-main-body p-4">
            <x-breadcrumb title='{{ isset($title) ? $title : "" }}' subTitle='{{ isset($subTitle) ? $subTitle : "" }}' />
            @yield('content')
        </div>

        {{-- ===== Footer ===== --}}
        <x-footer />

    </main>

    {{-- ===== Scripts ===== --}}
    <x-script script='{!! isset($script) ? $script : "" !!}' />
    @stack('scripts')

    {{-- Alert Success --}}
    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    <style>

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            z-index: 1040;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        body.sidebar-collapsed .sidebar {
            left: -250px;
        }

        /* Main container */
        .dashboard-main {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f9fafb;
            transition: margin-left 0.3s ease;
        }

        body.sidebar-collapsed .dashboard-main {
            margin-left: 0;
        }

        /* Navbar */
        .navbar-header {
            position: sticky !important;
            top: 0;
            z-index: 1050 !important;
            width: 100%;
        }

        /* Main content */
        .dashboard-main-body {
            flex: 1;
            padding: 1.5rem;
        }

        /* Transisi halus */
        body,
        body .card {
            transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        /* ===== PERBAIKAN MODE GELAP ===== */
        body[data-theme="light"] .dashboard-main {
            background: #f9fafb;
        }

        body[data-theme="light"] .dashboard-main-body {
            background: #f9fafb;
            color: #1e293b;
        }

        body[data-theme="dark"] .dashboard-main {
            background: #1e293b;
        }

        body[data-theme="dark"] .dashboard-main-body {
            background: #1e293b;
            color: #e2e8f0;
        }

        body[data-theme="dark"] .dashboard-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: -1px;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0.1),
                    rgba(255, 255, 255, 0.3),
                    rgba(255, 255, 255, 0.1));
            z-index: 10;
        }

        /* Kartu di mode gelap */
        body[data-theme="dark"] .card,
        body[data-theme="dark"] .dashboard-card,
        body[data-theme="dark"] .activity-card,
        body[data-theme="dark"] .chart-container,
        body[data-theme="dark"] .transaction-card {
            background: #334155 !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .card-header,
        body[data-theme="dark"] .card-body {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .text-muted,
        body[data-theme="dark"] .text-secondary {
            color: #94a3b8 !important;
        }

        body[data-theme="dark"] .form-control {
            background: #334155 !important;
            color: #e2e8f0 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .form-control:focus {
            background: #334155 !important;
            color: #e2e8f0 !important;
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.25) !important;
        }

        body[data-theme="dark"] .btn {
            color: #e2e8f0 !important;
        }

        body[data-theme="dark"] .btn-light {
            background: #334155 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .btn-primary {
            background: #0ea5e9 !important;
            border-color: #0ea5e9 !important;
        }

        /* Table */
        body[data-theme="dark"] .table {
            color: #e2e8f0 !important;
            background-color: #1e293b !important;
        }

        body[data-theme="dark"] .table thead th {
            background: #334155 !important;
            color: #e2e8f0 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .table td,
        body[data-theme="dark"] .table th {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        body[data-theme="dark"] .table tbody tr:hover {
            background-color: #273449 !important;
        }

        body[data-theme="dark"] .table-striped tbody tr:nth-of-type(odd) {
            background: rgba(255, 255, 255, 0.03) !important;
        }

        /* Breadcrumb */
        body[data-theme="dark"] .breadcrumb {
            background: #334155 !important;
        }

        body[data-theme="dark"] .breadcrumb-item,
        body[data-theme="dark"] .breadcrumb-item+.breadcrumb-item::before,
        body[data-theme="dark"] .breadcrumb-item.active {
            color: #94a3b8 !important;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                left: -250px;
            }

            body.sidebar-collapsed .sidebar {
                left: 0;
            }

            .dashboard-main {
                margin-left: 0 !important;
            }
        }
    </style>

    <script>
        // === Toggle sidebar & theme ===
        document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.querySelector(".navbar-header .menu-toggle, .navbar-header .toggle-icon, .navbar-header button");
            if (toggleBtn) {
                toggleBtn.addEventListener("click", function () {
                    document.body.classList.toggle("sidebar-collapsed");
                });
            }

            // === Toggle dark/light mode ===
            const themeToggle = document.querySelector('[data-theme-toggle]');
            const body = document.body;

            const currentTheme = localStorage.getItem('theme') || 'light';
            body.setAttribute('data-theme', currentTheme);

            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    const currentTheme = body.getAttribute('data-theme');
                    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                    body.setAttribute('data-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                });
            }
        });
    </script>
</body>
</html>
