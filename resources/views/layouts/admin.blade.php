<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — OPPA EATS</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <style>
        :root {
            --kr-red: #C8102E;
            --kr-red-dark: #9E0B23;
            --kr-red-soft: #FFF1F3;
            --kr-bg: #F1F3F5;
            --kr-sidebar: #1B2432;
            --kr-sidebar-hover: #283548;
            --kr-dark: #1E1B18;
        }

        body {
            background-color: var(--kr-bg);
            color: var(--kr-dark);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* Top Header Penuh di Atas */
        .admin-topbar {
            background-color: var(--kr-red);
            color: #ffffff;
            min-height: 54px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            z-index: 1030;
        }

        .admin-topbar .brand-box {
            width: 240px;
            flex-shrink: 0;
        }

        .admin-topbar .top-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .admin-topbar .top-link:hover,
        .admin-topbar .top-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        /* Wrapper Sidebar Kiri + Konten Kanan */
        .admin-wrapper {
            display: flex;
            min-height: calc(100vh - 54px);
        }

        .admin-sidebar-desktop {
            width: 240px;
            flex-shrink: 0;
            background-color: var(--kr-sidebar);
            color: #e2e8f0;
        }

        .admin-sidebar-title {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: #ffffff;
            padding: 1rem 1.15rem 0.65rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-sidebar .nav-link {
            color: rgba(226, 232, 240, 0.78);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.72rem 1.15rem;
            border-left: 3px solid transparent;
            border-radius: 0;
        }

        .admin-sidebar .nav-link:hover {
            background-color: var(--kr-sidebar-hover);
            color: #ffffff;
        }

        .admin-sidebar .nav-link.active {
            background-color: var(--kr-sidebar-hover);
            color: #ffffff;
            font-weight: 600;
            border-left-color: #ff6b81;
        }

        .admin-content {
            flex-grow: 1;
            min-width: 0;
        }

        /* Komponen Merah OPPA EATS */
        .btn-kr-red {
            background-color: var(--kr-red);
            border-color: var(--kr-red);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-kr-red:hover {
            background-color: var(--kr-red-dark);
            border-color: var(--kr-red-dark);
            color: #ffffff;
        }

        .btn-outline-kr-red {
            border-color: var(--kr-red);
            color: var(--kr-red);
            font-weight: 600;
        }

        .btn-outline-kr-red:hover {
            background-color: var(--kr-red);
            color: #ffffff;
        }

        .badge-kr-red {
            background-color: var(--kr-red-soft);
            color: var(--kr-red);
            border: 1px solid rgba(200, 16, 46, 0.25);
            font-weight: 600;
        }

        @media (max-width: 991.98px) {
            .admin-topbar .brand-box {
                width: auto;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
   
    <header class="admin-topbar d-flex align-items-center justify-content-between px-3 pe-lg-4 sticky-top">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-light d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebarMobile"
                    aria-controls="adminSidebarMobile">
                Menu
            </button>
            <a href="{{ route('admin.dashboard') }}" class="brand-box d-flex align-items-center gap-2 text-white text-decoration-none fw-bold">
                <img src="{{ asset('images/Logo.png') }}"
                     alt="Logo OPPA EATS"
                     style="height: 30px; background: #fff; padding: 2px 6px; border-radius: 5px;">
                <span>OPPA EATS</span>
            </a>

            <nav class="d-none d-md-flex align-items-center gap-1 ms-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="top-link">Lihat Website</a>
                <a href="{{ route('admin.dashboard') }}" class="top-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            </nav>
        </div>

      
        <div class="dropdown">
            <button class="btn btn-sm text-white dropdown-toggle fw-semibold d-flex align-items-center gap-1"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span>{{ ucfirst(auth()->user()->username ?? 'Administrator') }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                <li>
                    <span class="dropdown-item-text small text-muted">
                        Login sebagai <strong>{{ auth()->user()->username ?? 'admin' }}</strong>
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="px-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger w-100 text-start">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <div class="admin-wrapper">
    
        <aside class="admin-sidebar admin-sidebar-desktop d-none d-lg-block">
            <div class="admin-sidebar-title">Admin Menu</div>
            <ul class="nav flex-column pt-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}"
                       href="{{ route('admin.menus.index') }}">
                        Data Menu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                       href="{{ route('admin.users.index') }}">
                        Data User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}"
                       href="{{ route('admin.careers.index') }}">
                        Data Career
                    </a>
                </li>
            </ul>
        </aside>

     
        <div class="offcanvas offcanvas-start admin-sidebar"
             tabindex="-1"
             id="adminSidebarMobile"
             aria-labelledby="adminSidebarMobileLabel"
             style="width: 240px;">
            <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                <h6 class="offcanvas-title fw-bold text-white" id="adminSidebarMobileLabel">Admin Menu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0">
                <ul class="nav flex-column pt-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}"
                           href="{{ route('admin.menus.index') }}">
                            Data Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                           href="{{ route('admin.users.index') }}">
                            Data User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}"
                           href="{{ route('admin.careers.index') }}">
                            Data Career
                        </a>
                    </li>
                </ul>
            </div>
        </div>

      
        <main class="admin-content p-3 p-md-4">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
