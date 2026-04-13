@extends('admin.layout')
@section('title', 'Foglalások — Admin')

@section('content')

<div class="page-header">
    <div>
        <p class="page-label">Kezelés</p>
        <h1 class="page-title">Foglalások</h1>
    </div>
    @if($pending_count > 0)
        <span class="badge badge-gold" style="font-size:.65rem; padding:.4rem 1rem;">
            {{ $pending_count }} függőben lévő
        </span>
    @endif
</div>

{{-- SZŰRŐ --}}
<form method="GET" action="{{ route('admin.reservations') }}" class="search-bar">
    <div>
        <label class="form-label">Státusz</label>
        <select name="status" class="form-control" style="min-width:160px;">
            <option value="">Összes</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Függőben</option>
            <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Aktív</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Lezárt</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Lemondva</option>
        </select>
    </div>
    <button type="submit" class="btn btn-gold">Szűrés</button>
    @if(request('status'))
        <a href="{{ route('admin.reservations') }}" class="btn btn-ghost">Törlés</a>
    @endif
</form>

{{-- FOGLALÁSOK TÁBLÁZAT --}}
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
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse($reservations as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>
                    <strong style="color:var(--white);">{{ $r->user->name ?? '—' }}</strong>
                    <br>
                    <span style="color:var(--muted); font-size:.58rem;">{{ $r->user->email ?? '' }}</span>
                </td>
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
                <td>
                    <div style="display:flex; gap:.5rem; flex-wrap:wrap;">

                        @if($r->status === 'pending')
                            <form method="POST" action="{{ route('admin.reservations.approve', $r) }}">
                                @csrf
                                <button class="btn btn-success btn-sm">Jóváhagy</button>
                            </form>
                        @endif

                        @if($r->status === 'active')
                            <form method="POST" action="{{ route('admin.reservations.complete', $r) }}">
                                @csrf
                                <button class="btn btn-ghost btn-sm">Lezár</button>
                            </form>
                        @endif

                        @if(in_array($r->status, ['pending', 'active']))
                            <form method="POST" action="{{ route('admin.reservations.cancel', $r) }}"
                                  onsubmit="return confirm('Biztosan lemondod?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">Lemondás</button>
                            </form>
                        @endif

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center; color:var(--muted); padding:2rem;">
                    Nincs foglalás.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection