<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OPPA EATS') — 251011700508</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <style>
        :root {
            --kr-red: #C8102E;
            --kr-red-dark: #9E0B23;
            --kr-red-soft: #FFF1F3;
            --kr-cream: #FFFDFB;
            --kr-dark: #1E1B18;
        }

        body {
            background-color: var(--kr-cream);
            color: var(--kr-dark);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        
        .top-red-bar {
            background-color: var(--kr-red);
            color: #fff;
            font-size: 0.85rem;
        }

        .navbar-kr {
            background-color: #ffffff;
            border-bottom: 3px solid var(--kr-red);
            box-shadow: 0 4px 16px rgba(200, 16, 46, 0.08);
        }

        .navbar-kr .navbar-brand img {
            height: 48px;
            width: auto;
            object-fit: contain;
        }

        .navbar-kr .nav-link {
            color: var(--kr-dark);
            font-weight: 600;
            padding: 0.5rem 0.9rem;
            border-bottom: 2px solid transparent;
        }

        .navbar-kr .nav-link:hover,
        .navbar-kr .nav-link.active {
            color: var(--kr-red);
            border-bottom-color: var(--kr-red);
        }

        /* Komponen Aksen Merah */
        .btn-kr-red {
            background-color: var(--kr-red);
            border-color: var(--kr-red);
            color: #fff;
            font-weight: 600;
        }

        .btn-kr-red:hover {
            background-color: var(--kr-red-dark);
            border-color: var(--kr-red-dark);
            color: #fff;
        }

        .btn-outline-kr-red {
            border-color: var(--kr-red);
            color: var(--kr-red);
            font-weight: 600;
        }

        .btn-outline-kr-red:hover {
            background-color: var(--kr-red);
            color: #fff;
        }

        .badge-kr-red {
            background-color: var(--kr-red-soft);
            color: var(--kr-red);
            border: 1px solid rgba(200, 16, 46, 0.25);
            font-weight: 600;
        }

        .section-title-accent {
            display: inline-block;
            border-bottom: 3px solid var(--kr-red);
            padding-bottom: 4px;
        }

        
        .footer-kr {
            background-color: #191516;
            color: #f3ecec;
            border-top: 5px solid var(--kr-red);
        }

        .footer-kr a {
            color: #ffd6dd;
            text-decoration: none;
        }

        .footer-kr a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .kr-quote-box {
            background-color: rgba(200, 16, 46, 0.16);
            border-left: 4px solid var(--kr-red);
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    
    <div class="top-red-bar py-1">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <span>OPPA EATS • Buka Setiap Hari 10.00 – 22.00 WIB</span>
            <span>IG: <strong>@oppaeats.id</strong></span>
        </div>
    </div>

    
    <nav class="navbar navbar-expand-lg navbar-kr sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo OPPA EATS">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu*') ? 'active' : '' }}" href="{{ route('menu') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('career') ? 'active' : '' }}" href="{{ route('career') }}">Career</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-kr-red px-3">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-kr-red px-3">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    
    <main class="flex-grow-1">
        @yield('content')
    </main>

    
    <footer class="footer-kr pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 align-items-start justify-content-between">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo OPPA EATS" style="height: 40px; background: #fff; padding: 3px 6px; border-radius: 6px;">
                    </div>
                    <p class="small text-light opacity-75 mb-2">
                        OPPA EATS menghadirkan aneka hidangan Korea sehari-hari yang sering wara-wiri di drama Korea, mulai dari street food pedas manis, mie, nasi mangkuk, hingga minuman segar.
                    </p>
                    <p class="small mb-1"><strong>Alamat Outlet:</strong> Jl. Raya Puspitek No. 88, Pamulang, Tangerang Selatan</p>
                    <p class="small mb-1"><strong>Delivery Online:</strong> GoFood (<span class="text-white">OPPA EATS - Pamulang</span>) &amp; GrabFood (<span class="text-white">OPPA EATS</span>)</p>
                    <p class="small mb-1"><strong>Email:</strong> <a href="mailto:halo@oppaeats.id">halo@oppaeats.id</a></p>
                    <p class="small mb-0"><strong>Instagram:</strong> <a href="https://instagram.com/oppaeats.id" target="_blank" rel="noopener">@oppaeats.id</a></p>
                </div>

                <div class="col-lg-5">
                    <h6 class="fw-bold text-white mb-3">Korean Food Quote</h6>
                    <div class="kr-quote-box p-3 rounded-3">
                        <p class="fw-bold mb-1 text-white">"밥심이 힘이다." (Bapsimi him-ida)</p>
                        <p class="small mb-2 text-light opacity-90">
                            "Kekuatan sejati berasal dari semangkuk nasi hangat yang mengenyangkan."
                        </p>
                        <span class="small fst-italic" style="color: #ff9aa9;">— Pepatah Kuliner Korea</span>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4 opacity-50">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-light opacity-75">
                <span>&copy; {{ date('Y') }} OPPA EATS. All rights reserved.</span>
                <span>NIM: 251011700508 • Rekayasa Web</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
