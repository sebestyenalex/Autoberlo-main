@extends('admin.layout')
@section('title', 'Autók — Admin')

@section('content')

    <div class="page-header">
        <div>
            <p class="page-label">Kezelés</p>
            <h1 class="page-title">Autók</h1>
        </div>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-gold">+ Új autó</a>
    </div>

    {{-- KERESÉS + SZŰRŐ --}}
    <form method="GET" action="{{ route('admin.cars') }}" class="search-bar">
        <div>
            <label class="form-label">Keresés</label>
            <input type="text" name="search" class="form-control" placeholder="Márka, modell, rendszám..."
                value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label">Státusz</label>
            <select name="status" class="form-control" style="min-width:160px;">
                <option value="">Összes</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Elérhető</option>
                <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Kölcsönzött</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Szerviz</option>
            </select>
        </div>
        <button type="submit" class="btn btn-gold">Szűrés</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.cars') }}" class="btn btn-ghost">Törlés</a>
        @endif
    </form>

    {{-- AUTÓK TÁBLÁZAT --}}
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Autó</th>
                <th>Rendszám</th>
                <th>Üzemanyag</th>
                <th>Váltó</th>
                <th>Ár / nap</th>
                <th>Státusz</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cars as $car)
                <tr>
                    <td>{{ $car->id }}</td>
                    <td>
                        <strong style="color:var(--white);">{{ $car->brand }} {{ $car->model }}</strong>
                        <br>
                        <span style="color:var(--muted); font-size:.6rem;">{{ $car->year }} · {{ $car->color }}</span>
                    </td>
                    <td>{{ $car->license_plate }}</td>
                    <td>{{ $car->fuel->fuel ?? '—' }}</td>
                    <td>{{ $car->transmission->transmission ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.cars.status', $car) }}"
                            style="display:flex; align-items:center; gap:.4rem;">
                            @csrf
                            <input type="number" name="daily_price" value="{{ $car->daily_price }}" class="form-control"
                                style="width:90px; padding:.3rem .5rem; font-size:.62rem;" onchange="this.form.submit()">
                            <span style="color:var(--muted); font-size:.6rem;">Ft</span>
                        </form>
                    </td>
                    <td>
                        @if($car->status === 'available')
                            <span class="badge badge-green">Elérhető</span>
                        @elseif($car->status === 'rented')
                            <span class="badge badge-gold">Kölcsönzött</span>
                        @else
                            <span class="badge badge-muted">Szerviz</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:.5rem; flex-wrap:wrap;">

                            {{-- Státusz váltó --}}
                            <form method="POST" action="{{ route('admin.cars.status', $car) }}" style="display:inline;">
                                @csrf
                                <select name="status" class="form-control"
                                    style="padding:.3rem .5rem; font-size:.58rem; min-width:120px;"
                                    onchange="this.form.submit()">
                                    <option value="available" {{ $car->status === 'available' ? 'selected' : '' }}>Elérhető
                                    </option>
                                    <option value="rented" {{ $car->status === 'rented' ? 'selected' : '' }}>Kölcsönzött</option>
                                    <option value="maintenance" {{ $car->status === 'maintenance' ? 'selected' : '' }}>Szerviz
                                    </option>
                                </select>
                            </form>

                            {{-- Törlés --}}
                            <form method="POST" action="{{ route('admin.cars.destroy', $car) }}" style="display:inline;"
                                onsubmit="return confirm('Biztosan törlöd ezt az autót?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Törlés</button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:var(--muted); padding:2rem;">
                        Nincs találat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="font-size:.6rem; color:var(--muted); margin-top:1rem;">
        {{ $cars->count() }} autó összesen
    </p>

@endsection