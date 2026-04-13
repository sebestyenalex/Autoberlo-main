@extends('admin.layout')
@section('title', 'Dashboard — Admin')

@section('content')

<div class="page-header">
    <div>
        <p class="page-label">Áttekintés</p>
        <h1 class="page-title">Admin Dashboard</h1>
    </div>
    <span style="font-size:.6rem; color:var(--muted);">{{ now()->format('Y. m. d.') }}</span>
</div>

{{-- STAT KÁRTYÁK --}}
<div class="stat-grid">
    <div class="stat-card">
        <p class="stat-card-label">Összes autó</p>
        <p class="stat-card-value">{{ $stats['total_cars'] }}</p>
        <p class="stat-card-sub">{{ $stats['available_cars'] }} elérhető · {{ $stats['rented_cars'] }} kölcsönzött</p>
    </div>
    <div class="stat-card">
        <p class="stat-card-label">Aktív foglalások</p>
        <p class="stat-card-value">{{ $stats['active_reservations'] }}</p>
        <p class="stat-card-sub">{{ $stats['pending_reservations'] }} függőben</p>
    </div>
    <div class="stat-card">
        <p class="stat-card-label">Összes bevétel</p>
        <p class="stat-card-value">{{ number_format($stats['total_revenue'], 0, ',', ' ') }}</p>
        <p class="stat-card-sub">Ft</p>
    </div>
    <div class="stat-card">
        <p class="stat-card-label">Felhasználók</p>
        <p class="stat-card-value">{{ $stats['total_users'] }}</p>
        <p class="stat-card-sub">Regisztrált ügyfél</p>
    </div>
</div>

{{-- AUTÓ STÁTUSZOK --}}
<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5px; margin-bottom:2.5rem;">
    <div class="stat-card">
        <p class="stat-card-label">Szervizen</p>
        <p class="stat-card-value" style="color:var(--muted);">{{ $stats['maintenance_cars'] }}</p>
        <p class="stat-card-sub">autó szervizen</p>
    </div>
    <div class="stat-card">
        <p class="stat-card-label">Lemondott foglalások</p>
        <p class="stat-card-value" style="color:var(--red);">
            {{ \App\Models\Reservation::where('status','cancelled')->count() }}
        </p>
        <p class="stat-card-sub">összes lemondás</p>
    </div>
</div>

{{-- LEGUTÓBBI FOGLALÁSOK --}}
<div class="page-header" style="margin-top:1rem;">
    <div>
        <p class="page-label">Legutóbbi aktivitás</p>
        <h2 class="page-title" style="font-size:1.5rem;">Foglalások</h2>
    </div>
    <a href="{{ route('admin.reservations') }}" class="btn btn-ghost btn-sm">Összes →</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Ügyfél</th>
            <th>Autó</th>
            <th>Kezdés</th>
            <th>Visszahozatal</th>
            <th>Összeg</th>
            <th>Státusz</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recent_reservations as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->user->name ?? '—' }}</td>
                <td>{{ $r->car->brand ?? '' }} {{ $r->car->model ?? '—' }}</td>
                <td>{{ \Carbon\Carbon::parse($r->start_date)->format('Y. m. d.') }}</td>
                <td>{{ \Carbon\Carbon::parse($r->end_date)->format('Y. m. d.') }}</td>
                <td>{{ number_format($r->total_price, 0, ',', ' ') }} Ft</td>
                <td>
                    @if($r->status === 'active')
                        <span class="badge badge-green">Aktív</span>
                    @elseif($r->status === 'pending')
                        <span class="badge badge-gold">Függőben</span>
                    @elseif($r->status === 'completed')
                        <span class="badge badge-muted">Lezárt</span>
                    @else
                        <span class="badge badge-red">Lemondva</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center; color:var(--muted); padding:2rem;">
                    Még nincs foglalás.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection