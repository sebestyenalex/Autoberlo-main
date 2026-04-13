@extends('layouts.app')
@section('title', 'Flottánk — DriveElite')

@section('content')

{{-- ── OLDAL FEJLÉC ── --}}
<div style="padding: 7rem 3rem 3rem; border-bottom: 1px solid var(--border);">
    <div class="container">
        <p class="section-label">Prémium választék</p>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; font-weight:300; color:var(--white);">
            Autó<em style="font-style:italic; color:var(--gold);">flottánk</em>
        </h1>
    </div>
</div>

{{-- ── SZŰRŐ SÁV ── --}}
<div style="background:var(--charcoal); border-bottom:1px solid var(--border); padding:1.25rem 3rem;">
    <div class="container">
        <form method="GET" action="{{ route('cars.index') }}"
              style="display:flex; gap:1rem; align-items:flex-end; flex-wrap:wrap;">

            <div class="form-group" style="margin:0; min-width:160px;">
                <label class="form-label">Márka</label>
                <select name="brand" class="form-control">
                    <option value="">Összes</option>
                    @foreach($brands ?? [] as $brand)
                        <option value="{{ $brand }}"
                            {{ request('brand') == $brand ? 'selected' : '' }}>
                            {{ $brand }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin:0; min-width:160px;">
                <label class="form-label">Státusz</label>
                <select name="status" class="form-control">
                    <option value="">Összes</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>
                        Elérhető
                    </option>
                    <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>
                        Kölcsönzött
                    </option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                        Szerviz
                    </option>
                </select>
            </div>

            <div class="form-group" style="margin:0; min-width:160px;">
                <label class="form-label">Max. napi ár (Ft)</label>
                <input type="number" name="max_price" class="form-control"
                       placeholder="pl. 50000"
                       value="{{ request('max_price') }}" step="1000">
            </div>

            <button type="submit" class="btn btn-gold">Szűrés</button>

            @if(request()->hasAny(['brand','status','max_price']))
                <a href="{{ route('cars.index') }}" class="btn btn-ghost">Törlés</a>
            @endif

        </form>
    </div>
</div>

{{-- ── AUTÓ GRID ── --}}
<section class="container" style="padding: 3rem;">

    @if($cars->isEmpty())
        <div style="text-align:center; padding:5rem; color:var(--muted);">
            <p style="font-family:'Cormorant Garamond',serif; font-size:2rem; color:var(--white); margin-bottom:1rem;">
                Nincs találat
            </p>
            <p style="font-size:.72rem;">Próbálj más szűrési feltételeket!</p>
            <a href="{{ route('cars.index') }}" class="btn btn-gold" style="margin-top:1.5rem;">
                Összes autó
            </a>
        </div>
    @else
        <p style="font-size:.65rem; color:var(--muted); margin-bottom:2rem; letter-spacing:.1em;">
            {{ $cars->count() }} autó találva
        </p>

        <div class="car-grid"> 
            @foreach($cars as $car)
                <div class="car-card fade-up">

                    {{-- KÉP --}}
                    <div style="position:relative; overflow:hidden; aspect-ratio:16/9;">
                        <img src="{{ asset('images/cars/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="car-card-img">

                        {{-- STÁTUSZ BADGE --}}
                        <div style="position:absolute; top:1rem; right:1rem;">
                            @if($car->status === 'available')
                                <span class="badge badge-green">Elérhető</span>
                            @elseif($car->status === 'rented')
                                <span class="badge badge-red">Kölcsönzött</span>
                            @else
                                <span class="badge" style="color:var(--muted)">Szerviz</span>
                            @endif
                        </div>
                    </div>

                    {{-- ADATOK --}}
                    <div class="car-card-body">
                        <p class="car-category">{{ $car->color }} · {{ $car->year }}</p>
                        <p class="car-name">{{ $car->brand }} {{ $car->model }}</p>

                        <div class="car-meta">
                            <span> {{ $car->seats }} utas</span>
                            <span> {{ $car->license_plate }}</span>
                        </div>

                        <div class="car-footer">
                            <div class="car-price">
                                {{ number_format($car->daily_price, 0, ',', ' ') }}
                                <sup>Ft</sup><sub>/nap</sub>
                            </div>

                            @if($car->status === 'available')
                                <a href="{{ route('cars.show', $car) }}" class="btn btn-gold">
                                    Részletek
                                </a>
                            @else
                                <span class="btn btn-ghost" style="opacity:.4; cursor:not-allowed;">
                                    Nem elérhető
                                </span>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @endif

</section>

@endsection
