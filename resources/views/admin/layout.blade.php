<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — DriveElite')</title>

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
            --red: #c94c4c;
            --green: #6ca86c;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Mono', monospace;
            background: var(--black);
            color: var(--cream);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px 1fr;
            grid-template-rows: 60px 1fr;
        }

        /* ── TOP BAR ── */
        .admin-topbar {
            grid-column: 1 / -1;
            background: var(--charcoal);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .12em;
            color: var(--gold);
            text-decoration: none;
            text-transform: uppercase;
        }

        .admin-logo span {
            color: var(--cream);
            font-weight: 300;
        }

        .admin-logo-badge {
            font-family: 'DM Mono', monospace;
            font-size: .55rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--black);
            background: var(--gold);
            padding: .2rem .5rem;
            margin-left: .75rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-user {
            font-size: .65rem;
            letter-spacing: .1em;
            color: var(--muted);
        }

        /* ── SIDEBAR ── */
        .admin-sidebar {
            background: var(--charcoal);
            border-right: 1px solid var(--border);
            padding: 2rem 0;
            overflow-y: auto;
            position: sticky;
            top: 60px;
            height: calc(100vh - 60px);
        }

        .sidebar-section-label {
            font-size: .55rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--gold);
            padding: 0 1.5rem;
            margin-bottom: 1rem;
            margin-top: 1.5rem;
        }

        .sidebar-section-label:first-child {
            margin-top: 0;
        }

        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .7rem 1.5rem;
            font-size: .62rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--muted);
            text-decoration: none;
            transition: all .2s;
            border-left: 2px solid transparent;
        }

        .admin-nav-item:hover {
            color: var(--cream);
            background: rgba(201, 168, 76, .05);
        }

        .admin-nav-item.active {
            color: var(--gold);
            background: rgba(201, 168, 76, .08);
            border-left-color: var(--gold);
        }

        .admin-nav-item .nav-icon {
            width: 16px;
            height: 16px;
            opacity: .7;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--red);
            color: var(--white);
            font-size: .5rem;
            padding: .15rem .4rem;
            min-width: 18px;
            text-align: center;
        }

        /* ── MAIN CONTENT ── */
        .admin-content {
            padding: 2.5rem;
            overflow-y: auto;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }

        .page-label {
            font-size: .58rem;
            letter-spacing: .25em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .4rem;
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 300;
            color: var(--white);
        }

        /* ── STAT CARDS ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5px;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--charcoal);
            border: 1px solid var(--border);
            padding: 1.5rem;
        }

        .stat-card-label {
            font-size: .58rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .5rem;
        }

        .stat-card-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--gold);
            line-height: 1;
        }

        .stat-card-sub {
            font-size: .6rem;
            color: var(--muted);
            margin-top: .4rem;
        }

        /* ── TABLE ── */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--charcoal);
            border: 1px solid var(--border);
        }

        .admin-table th {
            font-size: .56rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            padding: .85rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
            background: var(--graphite);
        }

        .admin-table td {
            padding: .85rem 1rem;
            font-size: .68rem;
            color: var(--cream);
            border-bottom: 1px solid rgba(201, 168, 76, .07);
            vertical-align: middle;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .admin-table tr:hover td {
            background: rgba(201, 168, 76, .03);
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-family: 'DM Mono', monospace;
            font-size: .6rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            text-decoration: none;
            padding: .5rem 1.1rem;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all .2s;
            background: transparent;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--black);
            border-color: var(--gold);
        }

        .btn-gold:hover {
            background: var(--gold-pale);
        }

        .btn-ghost {
            color: var(--muted);
        }

        .btn-ghost:hover {
            color: var(--gold);
            border-color: var(--gold);
        }

        .btn-danger {
            color: var(--red);
            border-color: rgba(201, 76, 76, .3);
        }

        .btn-danger:hover {
            background: rgba(201, 76, 76, .1);
        }

        .btn-success {
            color: var(--green);
            border-color: rgba(108, 168, 108, .3);
        }

        .btn-success:hover {
            background: rgba(108, 168, 108, .1);
        }

        .btn-sm {
            padding: .35rem .75rem;
            font-size: .55rem;
        }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            font-size: .52rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: .2rem .6rem;
            border: 1px solid currentColor;
        }

        .badge-green {
            color: var(--green);
        }

        .badge-gold {
            color: var(--gold);
        }

        .badge-red {
            color: var(--red);
        }

        .badge-muted {
            color: var(--muted);
        }

        /* ── ALERTS ── */
        .alert {
            padding: .85rem 1.25rem;
            border-left: 3px solid var(--gold);
            background: rgba(201, 168, 76, .08);
            font-size: .68rem;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            border-left-color: var(--red);
            background: rgba(201, 76, 76, .08);
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: .58rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .4rem;
        }

        .form-control {
            width: 100%;
            background: var(--graphite);
            border: 1px solid var(--border);
            color: var(--cream);
            font-family: 'DM Mono', monospace;
            font-size: .72rem;
            padding: .75rem 1rem;
            outline: none;
            transition: border-color .2s;
        }

        .form-control:focus {
            border-color: var(--gold);
        }

        .form-control::placeholder {
            color: var(--muted);
        }

        /* ── SEARCH BAR ── */
        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: flex-end;
        }

        .search-bar .form-control {
            max-width: 300px;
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

        /* ── LOGOUT FORM ── */
        .logout-form {
            display: inline;
        }

        /* ── ADMIN RESPONSIVE ── */
        [@media (max-width: 768px) {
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
        }

        ]
    </style>

    @stack('styles')
</head>

<body>

    {{-- TOP BAR --}}
    <header class="admin-topbar">
        <div style="display:flex; align-items:center;">
            <a href="{{ route('home') }}" class="admin-logo">
                Drive<span>Elite</span>
            </a>
            <span class="admin-logo-badge">Admin</span>
        </div>

        <div class="topbar-actions">
            <span class="topbar-user">{{ Auth::user()->name }}</span>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">← Vissza a főoldalra</a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Kilépés</button>
            </form>
        </div>
    </header>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        <p class="sidebar-section-label">Áttekintés</p>

        <a href="{{ route('admin.dashboard') }}"
            class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>

        <p class="sidebar-section-label">Kezelés</p>

        <a href="{{ route('admin.cars') }}"
            class="admin-nav-item {{ request()->routeIs('admin.cars') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
            </svg>
            Autók
        </a>

        <a href="{{ route('admin.reservations') }}"
            class="admin-nav-item {{ request()->routeIs('admin.reservations') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Foglalások
            @if(isset($pendingCount) && $pendingCount > 0)
                <span class="nav-badge">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.users') }}"
            class="admin-nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Felhasználók
        </a>

        <p class="sidebar-section-label">Gyors linkek</p>

        <a href="{{ route('cars.index') }}" class="admin-nav-item" target="_blank">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            Flotta megtekintése
        </a>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="admin-content">

        {{-- Flash üzenetek --}}
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>