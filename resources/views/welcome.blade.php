@extends('layouts.app')
@section('title', 'DriveElite — Prémium Autókölcsönző')
@section('content')
    {{-- ── HERO ── --}}
    <section class="hero">
        <div class="hero-left">
            <p class="hero-tag fade-up">✦ Magyarország prémium autókölcsönzője</p>
            <h1 class="hero-title fade-up delay-1">
                Vezess<br><em>Stílusban,</em><br>Fizess Okosan.
            </h1>
            <p class="hero-desc fade-up delay-2">
                Prémium és hétköznapi autóink bármilyen alkalomra ideálisak.
                Egyszerű online foglalás, rugalmas feltételek, 24/7 ügyfélszolgálat.
            </p>
        </div>
        <div class="hero-right">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1400&q=80" alt="Prémium autó"
                class="hero-img">
        </div>
    </section>
    {{-- ── KERESŐ WIDGET ── --}}
    <section id="search"
        style="background:var(--charcoal); border-top:1px solid var(--border); border-bottom:1px solid var(--border); padding:2.5rem 3rem;">
        <div class="container">
            <p
                style="font-size:.6rem; letter-spacing:.25em; text-transform:uppercase; color:var(--gold); margin-bottom:1.5rem;">
                ✦ Gyors foglalás
            </p>
            <form method="GET" action="{{ route('cars.index') }}">
                {{-- FŐ SZŰRŐK --}}
                <div style="display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr auto; gap:1rem; align-items:flex-end;">
                    {{-- ÁTVÉTEL HELYE --}}
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Átvétel helye</label>
                        <select name="location" class="form-control">
                            <option value="">— Válassz helyszínt —</option>
                            <optgroup label=" Budapest">
                                <option value="bp-belvaros">Budapest — Belváros (Vörösmarty tér)</option>

                                <option value="bp-andrassy">Budapest — Andrássy út</option>
                                <option value="bp-keleti">Budapest — Keleti pályaudvar</option>
                                <option value="bp-nyugati">Budapest — Nyugati pályaudvar</option>
                            </optgroup>
                            <optgroup label=" Nyugat-Magyarország">
                                <option value="szombathely">Szombathely — Centrum</option>
                            </optgroup>
                            <optgroup label=" Balaton">
                                <option value="balaton">Balaton — Siófok</option>
                            </optgroup>
                        </select>
                    </div>
                    {{-- ÁTVÉTEL DÁTUMA --}}
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Átvétel dátuma</label>
                        <input type="date" name="start_date" class="form-control" min="{{ date('Y-m-d') }}"
                            value="{{ date('Y-m-d') }}" id="start-date" onchange="updateMinEnd()">
                    </div>
                    {{-- VISSZAHOZATAL DÁTUMA --}}
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Visszahozatal dátuma</label>
                        <input type="date" name="end_date" class="form-control"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                            id="end-date">
                    </div>
                    {{-- MAX ÁR --}}
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Max. napi ár (Ft)</label>
                        <input type="number" name="max_price" class="form-control" placeholder="pl. 30 000" step="1000">
                    </div>
                    {{-- GOMB --}}
                    <button type="submit" class="btn btn-gold" style="white-space:nowrap; padding:.85rem 2rem;">
                        Autókat keresek
                    </button>

                </div>
                {{-- EXTRA SZŰRŐK --}}
                <div
                    style="display:flex; gap:2rem; margin-top:1.25rem; flex-wrap:wrap; padding-top:1rem; border-top:1px solid var(--border);">
                    <label
                        style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="only_available" value="1" style="accent-color:var(--gold);">
                        Csak elérhető autók
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="electric" value="1" style="accent-color:var(--gold);">
                        Elektromos / Hibrid
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="automatic" value="1" style="accent-color:var(--gold);">
                        Csak automata váltó
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="seven_seats" value="1" style="accent-color:var(--gold);">
                        7+ férőhely
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="premium" value="1" style="accent-color:var(--gold);">
                        Csak prémium autók
                    </label>
                </div>
            </form>
        </div>
    </section>
    {{-- ── STATISZTIKÁK ── --}}
    <section class="container">
        <div class="stat-bar">
            <div class="stat-item">
                <span class="stat-number">45<sup>+</sup></span>
                <span class="stat-label">Autó a flottában</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">8</span>
                <span class="stat-label">Év tapasztalat</span>

            </div>
            <div class="stat-item">
                <span class="stat-number">4800<sup>+</sup></span>
                <span class="stat-label">Elégedett ügyfél</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Ügyfélszolgálat</span>
            </div>
        </div>
    </section>
    {{-- ── MIÉRT MINKET ── --}}
    <section class="container" style="padding:2rem 3rem;">
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1.5px; margin-bottom:4rem;">
            <div style="background:var(--charcoal); padding:2rem; border:1px solid var(--border);">
                <p style="font-size:1.5rem; margin-bottom:1rem;"> </p>
                <p
                    style="font-family:'Cormorant Garamond',serif; font-size:1.3rem; color:var(--white); margin-bottom:.5rem;">
                    Azonnali foglalás</p>
                <p style="font-size:.68rem; color:var(--muted); line-height:1.8;">Foglalj percek alatt online,
                    visszaigazolás azonnali emailben.</p>
            </div>
            <div style="background:var(--charcoal); padding:2rem; border:1px solid var(--border); border-left:none;">
                <p style="font-size:1.5rem; margin-bottom:1rem;"> </p>
                <p
                    style="font-family:'Cormorant Garamond',serif; font-size:1.3rem; color:var(--white); margin-bottom:.5rem;">
                    Ingyenes lemondás</p>
                <p style="font-size:.68rem; color:var(--muted); line-height:1.8;">48 órán belül díjmentesen lemondhatod a
                    foglalásodat.</p>
            </div>
            <div style="background:var(--charcoal); padding:2rem; border:1px solid var(--border); border-left:none;">
                <p style="font-size:1.5rem; margin-bottom:1rem;"> </p>
                <p
                    style="font-family:'Cormorant Garamond',serif; font-size:1.3rem; color:var(--white); margin-bottom:.5rem;">
                    6 helyszín</p>
                <p style="font-size:.68rem; color:var(--muted); line-height:1.8;">Budapest 4 pontján, Szombathelyen és a
                    Balatonnál.</p>
            </div>
        </div>
    </section>
    {{-- ── KIEMELT AUTÓK ── --}}
    <section class="container" style="padding-bottom:5rem;">
        <div class="section-header">
            <div>
                <p class="section-label">Prémium választék</p>
                <h2 class="section-title">Kiemelt Járművek</h2>
            </div>
            <a href="{{ route('cars.index') }}" class="btn btn-ghost">Összes megtekintése →</a>
        </div>
        <div class="car-grid">
            @forelse($featuredCars ?? [] as $car)
                <div class="car-card">
                    <div style="position:relative; overflow:hidden; aspect-ratio:16/9;">

                        <img src="{{ $car->image ? asset('images/' . $car->image) : 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=600&q=70' }}"
                            alt="{{ $car->brand }} {{ $car->model }}" class="car-card-img">
                        @if($car->status === 'available')
                            <span class="badge badge-green" style="position:absolute;top:1rem;right:1rem;">Elérhető</span>
                        @endif
                    </div>
                    <div class="car-card-body">
                        <p class="car-category">{{ $car->color }} · {{ $car->year }}</p>
                        <p class="car-name">{{ $car->brand }} {{ $car->model }}</p>
                        <div class="car-meta">
                            <span>{{ $car->seats }} utas</span>
                            <span>{{ $car->transmission->transmission ?? '—' }}</span>
                            <span>{{ $car->fuel->fuel ?? '—' }}</span>
                        </div>
                        <div class="car-footer">
                            <div class="car-price">
                                {{ number_format($car->daily_price, 0, ',', ' ') }}
                                <sup>Ft</sup><sub>/nap</sub>
                            </div>
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-gold">Részletek</a>
                        </div>
                    </div>
                </div>
            @empty
                @foreach([
                                ['Mercedes-Benz', 'E-Class', '2023', 'Automata', '5', '28 500'],
                                ['BMW', '5 Series', '2023', 'Automata', '5', '31 000'],
                                ['Audi', 'Q7', '2022', 'Automata', '7', '35 000'],
                            ] as $c)
                                    <div class="car-card">
                                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=600&q=70"
                                    alt="{{ $c[0] }}" class="car-card-img">
                                        <div class="car-card-body">
                                        <p class="car-category">{{ $c[2] }}</p>
                                    <p class="car-name">{{ $c[0] }} {{ $c[1] }}</p>
                                    <div class="car-meta">
                                        <span>{{ $c[4] }} utas</span>
                                        <span>{{ $c[3] }}</span>
                                    </div>
                                <div class="car-footer">
                            <div class="car-price">{{ $c[5] }}<sup>Ft</sup><sub>/nap</sub></div>
                            <a href="#" class="btn btn-gold">Részletek</a>
                            </div>
                    </div>
                        </div>
                @endforeach
            @endforelse

        </div>
            </section>
            @push('scripts')
                        <script>
                        function updateMinEnd() {
                        const start = document.getElementById('start-date').value;
                        if (!start) return;
                        const next = new Date(start);
                        next.setDate(next.getDate() + 1);
                            const minEnd = next.toISOString().split('T')[0];
                        const endInput = document.getElementById('end-date');
                    endInput.min = minEnd;
                if (endInput.value <= start) {
                endInput.value = minEnd;
                }
                }
                </script>
            @endpush
@endsection