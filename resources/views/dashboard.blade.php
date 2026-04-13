@extends('layouts.app')
@section('title', 'Irányítópult — DriveElite')

@section('content')
<div class="layout-sidebar">

    {{-- ── OLDALSÁV ── --}}
    <aside class="sidebar">
        <div class="sidebar-section">
            <p class="section-label" style="padding:0 1.5rem;">Navigáció</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Irányítópult
        </a>

        <a href="{{ route('bookings.index') }}"
           class="sidebar-nav-item {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Foglalásaim
        </a>

        <div>
        <a href="#" onclick="this.parentElement.classList.toggle('open')"
            class="sidebar-nav-item">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-width="1.5"
                    d="M19 9l-7 7-7-7"/>
            </svg>
            Autóink
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
            style="margin-left:auto; transition:transform .2s;"
            class="chevron">
            <path stroke-linecap="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
        </svg>
        </a>
<div class="submenu">
    <a href="{{ route('cars.index') }}" class="sidebar-nav-item"
    style="padding-left:3rem;">
    Autóbérlés
        </a>
    <a href="{{route('cars.submit')}}" class="sidebar-nav-item"
        style="padding-left:3rem;">
        Autó beadása
        </a>
    </div>
</div>

        @can('admin')
        <div style="margin-top:2rem; border-top:1px solid var(--border); padding-top:2rem;">
            <p class="section-label" style="padding:0 1.5rem; margin-bottom:1rem;">Admin</p>
            <a href="{{ route('admin.cars.index') }}"   class="sidebar-nav-item">Flotta kezelése</a>
            <a href="{{ route('admin.users.index') }}"  class="sidebar-nav-item">Felhasználók</a>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-nav-item">Riportok</a>
        </div>
        @endcan
    </aside>

    {{-- ── TARTALOM ── --}}
    <div class="content-area">

        <div class="section-header">
            <div>
                <p class="section-label">Üdvözlünk</p>
                <h2 class="section-title">{{ Auth::user()->name }}</h2>
            </div>
        </div>

        {{-- Rövid statisztikák --}}
        <div class="stat-bar" style="margin:0 0 3rem;">
    <div class="stat-item">
        <span class="stat-number">{{ $stats['active_reservations'] ?? 0 }}</span>
        <span class="stat-label">Aktív foglalás</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">{{ $stats['total_cars'] ?? 0 }}</span>
        <span class="stat-label">Összes autó</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">{{ number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') }}</span>
        <span class="stat-label">Összes bevétel (Ft)</span>
    </div>
    <div class="stat-item">
        <span class="stat-number">{{ $stats['total_users'] ?? 0 }}</span>
        <span class="stat-label">Regisztrált tagok</span>
    </div>
</div>

        @can('admin')
    <div class="search-bar" style="margin-bottom: 2rem; background: var(--card-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border);">
        <form action="{{ route('admin.dashboard') }}" method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" placeholder="Keresés autó vagy ügyfél alapján..." 
                   value="{{ request('search') }}" 
                   style="flex: 1; background: #1a1a1a; border: 1px solid var(--border); color: white; padding: 0.8rem; border-radius: 0.5rem;">
            <button type="submit" class="btn btn-gold">Keresés</button>
        </form>
    </div>
@endcan

        {{-- Legutóbbi foglalások táblázat --}}
        <div class="section-header">
            <div>
                <p class="section-label">Történet</p>
                <h2 class="section-title" style="font-size:1.8rem">Legutóbbi Foglalások</h2>
            </div>
            <a href="{{route('cars.index') }}" class="btn btn-gold">+ Új foglalás</a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Autó</th>
                    <th>Kezdés</th>
                    <th>Visszahozatal</th>
                    <th>Összeg</th>
                    <th>Státusz</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings ?? [] as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                        <td>{{ $booking->start_date->format('Y. m. d.') }}</td>
                        <td>{{ $booking->end_date->format('Y. m. d.') }}</td>
                        <td>{{ number_format($booking->total_price, 0, ',', ' ') }} Ft</td>
                        <td>
                            @if($booking->status === 'active')
                                <span class="badge badge-green">Aktív</span>
                            @elseif($booking->status === 'pending')
                                <span class="badge badge-gold">Várakozó</span>
                            @else
                                <span class="badge" style="color:var(--muted)">Lezárt</span>
                            @endif
                        </td>
                        <td>
        <div style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
            @if($booking->status === 'pending')
                <form action="{{ route('admin.reservations.approve', $booking->id) }}" method="POST" style="margin:0;">
                    @csrf
                    <button class="btn" style="background:#28a745; color:white; padding:.4rem .7rem; font-size:.6rem; border:none; border-radius:4px; cursor:pointer;">ELFOGAD</button>
                </form>
                <form action="{{ route('admin.reservations.reject', $booking->id) }}" method="POST" style="margin:0;">
                    @csrf
                    <button class="btn" style="background:#dc3545; color:white; padding:.4rem .7rem; font-size:.6rem; border:none; border-radius:4px; cursor:pointer;">ELVET</button>
                </form>
            @endif
            
            <a href="{{ route('bookings.show', $booking) }}"
            class="btn btn-ghost" style="padding:.4rem .9rem; font-size:.58rem; margin:0;">
            Részletek
            </a>
        </div>
    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--muted);padding:3rem;">
                            Még nincs foglalásod. <a href="{{ route('cars.index') }}"
                            style="color:var(--gold)">Böngéssz autóink között →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
