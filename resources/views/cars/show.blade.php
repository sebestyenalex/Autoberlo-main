@extends('layouts.app')
@section('title', $car->brand . ' ' . $car->model . ' — DriveElite')

@section('content')

<div style="padding-top:5rem;">
    <div class="container" style="padding:3rem;">

        {{-- VISSZA GOMB --}}
        <a href="{{ route('cars.index') }}"
           style="font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--muted); text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; margin-bottom:2rem;">
            ← Vissza a flottához
        </a>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:3rem; align-items:start;">

            {{-- BAL: KÉP --}}
            <div>
                <img src="{{ $car->image ? asset('images/cars/' . $car->image) : 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&q=80' }}"
                     alt="{{ $car->brand }} {{ $car->model }}"
                     style="width:100%; aspect-ratio:16/9; object-fit:cover; filter:grayscale(10%);">

                {{-- STÁTUSZ --}}
                <div style="margin-top:1rem;">
                    @if($car->status === 'available')
                        <span class="badge badge-green">✓ Elérhető bérlésre</span>
                    @elseif($car->status === 'rented')
                        <span class="badge badge-red">Jelenleg kölcsönzött</span>
                    @else
                        <span class="badge" style="color:var(--muted)">Szervizen</span>
                    @endif
                </div>
            </div>

            {{-- JOBB: ADATOK + FOGLALÁS --}}
            <div>
                <p class="section-label">{{ $car->year }} · {{ $car->color }}</p>
                <h1 style="font-family:'Cormorant Garamond',serif; font-size:3rem; font-weight:300; color:var(--white); margin-bottom:2rem; line-height:1.1;">
                    {{ $car->brand }}<br>
                    <em style="font-style:italic; color:var(--gold);">{{ $car->model }}</em>
                </h1>

                {{-- ADATOK TÁBLÁZAT --}}
                <div style="border:1px solid var(--border); margin-bottom:2rem;">
                    <div style="display:grid; grid-template-columns:1fr 1fr;">

                        <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border); border-right:1px solid var(--border);">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Márka</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->brand }}</p>
                        </div>

                        <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border);">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Modell</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->model }}</p>
                        </div>

                        <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border); border-right:1px solid var(--border);">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Évjárat</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->year }}</p>
                        </div>

                        <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border);">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Szín</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->color }}</p>
                        </div>

                        <div style="padding:1rem 1.25rem; border-right:1px solid var(--border);">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Férőhely</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->seats }} utas</p>
                        </div>

                        <div style="padding:1rem 1.25rem;">
                            <p style="font-size:.58rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">Rendszám</p>
                            <p style="font-size:.85rem; color:var(--white);">{{ $car->license_plate }}</p>
                        </div>

                    </div>
                </div>

                {{-- ÁR --}}
                <div style="display:flex; align-items:baseline; gap:.5rem; margin-bottom:2rem;">
                    <span style="font-family:'Cormorant Garamond',serif; font-size:3.5rem; font-weight:300; color:var(--gold);">
                        {{ number_format($car->daily_price, 0, ',', ' ') }}
                    </span>
                    <span style="font-size:.7rem; color:var(--muted);">Ft / nap</span>
                </div>

                {{-- FOGLALÁS FORM --}}
                @if($car->status === 'available')
                    @auth
                        <form method="POST" action="{{ route('reservations.store') }}">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id }}">

                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                                <div class="form-group" style="margin:0;">
                                    <label class="form-label">Kezdő dátum</label>
                                    <input type="date" name="start_date" class="form-control"
                                           min="{{ date('Y-m-d') }}"
                                           value="{{ old('start_date') }}" required>
                                </div>
                                <div class="form-group" style="margin:0;">
                                    <label class="form-label">Befejező dátum</label>
                                    <input type="date" name="end_date" class="form-control"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                           value="{{ old('end_date') }}" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gold" style="width:100%; justify-content:center; padding:1rem;">
                                Foglalás indítása
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gold"
                           style="width:100%; justify-content:center; padding:1rem; display:flex;">
                            Belépés a foglaláshoz
                        </a>
                    @endauth
                @else
                    <div class="alert" style="text-align:center;">
                        Ez az autó jelenleg nem elérhető foglalásra.
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection
