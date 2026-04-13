<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DriveElite — Prémium Autókölcsönző')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=DM+Mono:wght@300;400&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --black: #0a0a08;
            --charcoal: #161614;
            --graphite: #222220;
            --gold: #c9a84c;
            --gold-pale: #e8d5a3;
            --cream: #f5f0e8;
            --white: #fdfcfa;
            --muted: #6b6b65;
            --border: rgba(201, 168, 76, .18);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Mono', monospace;
            background: var(--black);
            color: var(--cream);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NOISE TEXTURE OVERLAY ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ── NAV ── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 3rem;
            border-bottom: 1px solid var(--border);
            background: rgba(10, 10, 8, .85);
            backdrop-filter: blur(18px);
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: .12em;
            color: var(--gold);
            text-decoration: none;
            text-transform: uppercase;
        }

        .nav-logo span {
            color: var(--cream);
            font-weight: 300;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: .7rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            transition: color .25s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--gold);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-family: 'DM Mono', monospace;
            font-size: .65rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            text-decoration: none;
            padding: .65rem 1.5rem;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all .25s;
        }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
        }

        .btn-ghost:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--black);
            border-color: var(--gold);
            font-weight: 500;
        }

        .btn-gold:hover {
            background: var(--gold-pale);
            border-color: var(--gold-pale);
        }

        /* ── HERO (only on welcome page) ── */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 8rem 3rem 5rem;
            position: relative;
            z-index: 1;
        }

        .hero-tag {
            font-size: .6rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3.5rem, 6vw, 6rem);
            font-weight: 300;
            line-height: 1.05;
            color: var(--white);
            margin-bottom: 2rem;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            font-size: .72rem;
            line-height: 1.8;
            color: var(--muted);
            max-width: 380px;
            margin-bottom: 3rem;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .hero-right {
            position: relative;
            overflow: hidden;
        }

        .hero-right::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, var(--black) 0%, transparent 40%);
        }

        .hero-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(30%) contrast(1.1);
            opacity: .7;
        }

        /* ── TICKER ── */
        .ticker {
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            overflow: hidden;
            padding: .75rem 0;
            background: var(--charcoal);
        }

        .ticker-inner {
            display: flex;
            gap: 4rem;
            animation: ticker 22s linear infinite;
            width: max-content;
        }

        .ticker-item {
            font-size: .6rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap;
        }

        .ticker-item span {
            color: var(--gold);
            margin-right: .5rem;
        }

        @keyframes ticker {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        /* ── MAIN CONTENT ── */
        main {
            position: relative;
            z-index: 1;
            padding-top: 80px;
            /* nav height */
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 3rem;
        }

        /* ── SECTION HEADERS ── */
        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .section-label {
            font-size: .6rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .5rem;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--white);
        }

        /* ── CAR CARDS ── */
        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5px;
        }

        .car-card {
            background: var(--charcoal);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform .4s cubic-bezier(.16, 1, .3, 1);
        }

        .car-card:hover {
            transform: translateY(-4px);
        }

        .car-card-img {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            filter: grayscale(20%);
            transition: filter .4s, transform .4s;
        }

        .car-card:hover .car-card-img {
            filter: grayscale(0%);
            transform: scale(1.03);
        }

        .car-card-body {
            padding: 1.5rem;
            border-top: 1px solid var(--border);
        }

        .car-category {
            font-size: .58rem;
            letter-spacing: .25em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .4rem;
        }

        .car-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--white);
            margin-bottom: .25rem;
        }

        .car-meta {
            display: flex;
            gap: 1.5rem;
            font-size: .62rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }

        .car-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .car-price {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 300;
            color: var(--cream);
        }

        .car-price sup {
            font-size: .65rem;
            font-family: 'DM Mono', monospace;
            color: var(--muted);
            vertical-align: super;
        }

        .car-price sub {
            font-size: .58rem;
            font-family: 'DM Mono', monospace;
            color: var(--muted);
        }

        /* ── STAT BAR ── */
        .stat-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border: 1px solid var(--border);
            margin: 4rem 0;
        }

        .stat-item {
            padding: 2rem;
            text-align: center;
            border-right: 1px solid var(--border);
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 300;
            color: var(--gold);
            display: block;
        }

        .stat-label {
            font-size: .6rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--muted);
            margin-top: .25rem;
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: .6rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .5rem;
        }

        .form-control {
            width: 100%;
            background: var(--graphite);
            border: 1px solid var(--border);
            color: var(--cream);
            font-family: 'DM Mono', monospace;
            font-size: .75rem;
            padding: .85rem 1rem;
            outline: none;
            transition: border-color .25s;
            -webkit-appearance: none;
        }

        .form-control:focus {
            border-color: var(--gold);
        }

        .form-control::placeholder {
            color: var(--muted);
        }

        select.form-control option {
            background: var(--graphite);
        }

        /* ── SEARCH WIDGET ── */
        .search-widget {
            background: var(--charcoal);
            border: 1px solid var(--border);
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: flex-end;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 1rem 1.5rem;
            border-left: 3px solid var(--gold);
            background: rgba(201, 168, 76, .08);
            font-size: .72rem;
            color: var(--cream);
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            border-left-color: #c94c4c;
            background: rgba(201, 76, 76, .08);
        }

        /* ── TABLE ── */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            font-size: .58rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            padding: .75rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .table td {
            padding: 1rem;
            font-size: .72rem;
            color: var(--cream);
            border-bottom: 1px solid rgba(201, 168, 76, .07);
            vertical-align: middle;
        }

        .table tr:hover td {
            background: rgba(201, 168, 76, .04);
        }

        /* ── BADGE ── */
        .badge {
            display: inline-block;
            font-size: .55rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            padding: .25rem .7rem;
            border: 1px solid currentColor;
        }

        .badge-gold {
            color: var(--gold);
        }

        .badge-green {
            color: #6ca86c;
        }

        .badge-red {
            color: #c94c4c;
        }

        /* ── SIDEBAR LAYOUT ── */
        .layout-sidebar {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 0;
            min-height: calc(100vh - 80px);
        }

        .sidebar {
            background: var(--charcoal);
            border-right: 1px solid var(--border);
            padding: 2.5rem 0;
            position: sticky;
            top: 80px;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar-section {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem 1.5rem;
            font-size: .65rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s, background .2s;
        }

        .sidebar-nav-item:hover,
        .sidebar-nav-item.active {
            color: var(--gold);
            background: rgba(201, 168, 76, .06);
        }

        .sidebar-nav-item svg {
            width: 14px;
            height: 14px;
            opacity: .6;
        }

        .content-area {
            padding: 3rem;
        }

        /* ── FOOTER ── */
        footer {
            border-top: 1px solid var(--border);
            padding: 3rem;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            background: var(--charcoal);
            position: relative;
            z-index: 1;
        }

        .footer-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: .12em;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .footer-desc {
            font-size: .68rem;
            line-height: 1.8;
            color: var(--muted);
            max-width: 260px;
        }

        .footer-heading {
            font-size: .6rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1.25rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: .6rem;
        }

        .footer-links a {
            font-size: .68rem;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .footer-links a:hover {
            color: var(--cream);
        }

        .footer-bottom {
            border-top: 1px solid var(--border);
            padding: 1.25rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--charcoal);
        }

        .footer-copy {
            font-size: .6rem;
            letter-spacing: .12em;
            color: var(--muted);
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--black);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--graphite);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gold);
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp .7s ease both;
        }

        .delay-1 {
            animation-delay: .1s;
        }

        .delay-2 {
            animation-delay: .22s;
        }

        .delay-3 {
            animation-delay: .34s;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            nav {
                padding: 1rem 1.5rem;
            }

            .nav-links {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero-right {
                display: none;
            }

            .search-widget {
                grid-template-columns: 1fr;
            }

            .stat-bar {
                grid-template-columns: 1fr 1fr;
            }

            footer {
                grid-template-columns: 1fr 1fr;
            }

            .layout-sidebar {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .content-area {
                padding: 1.5rem;
            }
        }

        /* ── ADMIN RESPONSIVE ── */
        @media (max-width: 768px) {
            body {
                grid-template-columns: 1fr;
                grid-template-rows: 60px 1fr;
            }

            .admin-sidebar {
                display: none;
            }

            .admin-content {
                padding: 1.25rem;
            }

            .admin-topbar {
                padding: 0 1rem;
            }

            .topbar-actions {
                gap: .5rem;
            }

            .topbar-user {
                display: none;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .search-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-bar .form-control {
                max-width: 100%;
            }

            .admin-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .btn span {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- ── NAVIGATION ── --}}
    <nav>
        <a href="{{ route('home') }}" class="nav-logo">Drive<span>Elite</span></a>

        <ul class="nav-links">
            <li><a href="{{ route('cars.index') }}"
                    class="{{ request()->routeIs('cars.*') ? 'active' : '' }}">Flotta</a></li>
            <li><a href="{{ route('bookings.index') }}"
                    class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">Foglalásaim</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Rólunk</a></li>
            <li><a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kapcsolat</a></li>
        </ul>

        <div class="nav-actions">
            @auth
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Admin Panel</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost">{{ Auth::user()->name }}</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Kilépés</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Belépés</a>
                <a href="{{ route('register') }}" class="btn btn-gold">Regisztráció</a>
            @endauth
        </div>
    </nav>

    {{-- ── FLASH MESSAGES ── --}}
    @if(session('success'))
        <div style="position:fixed;top:90px;right:2rem;z-index:200;max-width:360px;">
            <div class="alert fade-up">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div style="position:fixed;top:90px;right:2rem;z-index:200;max-width:360px;">
            <div class="alert alert-danger fade-up">{{ session('error') }}</div>
        </div>
    @endif

    {{-- ── MAIN ── --}}
    <main>
        @yield('content')
    </main>

    {{-- ── TICKER ── --}}
    @unless(request()->routeIs('dashboard') || request()->routeIs('admin.*'))
        <div class="ticker">
            <div class="ticker-inner">
                @foreach(array_fill(0, 2, null) as $_)
                    <span class="ticker-item"><span>✦</span> Ingyenes lemondás 48 órán belül</span>
                    <span class="ticker-item"><span>✦</span> Teli tankkal adjuk, teli tankkal kérjük vissza</span>
                    <span class="ticker-item"><span>✦</span> Casco biztosítás opcionálisan</span>
                    <span class="ticker-item"><span>✦</span> 24/7 útisegítség</span>
                    <span class="ticker-item"><span>✦</span> Érintésmentes átvétel</span>
                    <span class="ticker-item"><span>✦</span> Prémium autók Budapest szívéből</span>
                @endforeach
            </div>
        </div>
    @endunless

    {{-- ── FOOTER ── --}}
    @unless(request()->routeIs('dashboard') || request()->routeIs('admin.*'))
        <footer>
            <div>
                <div class="footer-brand">Drive<span style="color:var(--cream);font-weight:300">Elite</span></div>
                <p class="footer-desc">Prémium autókölcsönző szolgáltatás Budapestről. Válaszd a luxust — bérelj
                    kényelmesen.</p>
            </div>
            <div>
                <p class="footer-heading">Flotta</p>
                <ul class="footer-links">
                    <li><a href="#">Limuzinok</a></li>
                    <li><a href="#">SUV-ok</a></li>
                    <li><a href="#">Sportautók</a></li>
                    <li><a href="#">Elektromosak</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Információ</p>
                <ul class="footer-links">
                    <li><a href="#">Bérlési feltételek</a></li>
                    <li><a href="#">Biztosítás</a></li>
                    <li><a href="#">ÁSZF</a></li>
                    <li><a href="#">Adatvédelem</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">Elérhetőség</p>
                <ul class="footer-links">
                    <li><a href="#">+36 1 234 5678</a></li>
                    <li><a href="#">info@driveelite.hu</a></li>
                    <li><a href="#">1051 Budapest, Vörösmarty tér 4.</a></li>
                </ul>
            </div>
        </footer>
        <div class="footer-bottom">
            <span class="footer-copy">© {{ date('Y') }} DriveElite. Minden jog fenntartva.</span>
            <span class="footer-copy">Szakdolgozat — Laravel projekt</span>
        </div>
    @endunless

    @stack('scripts')
</body>

</html>