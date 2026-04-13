@extends('layouts.app')
@section('title', 'Új Foglalás — DriveElite')

@section('content')
<div style="padding-top:5rem;">
    <div class="container" style="padding:3rem; max-width:800px;">

        {{-- FEJLÉC --}}
        <a href="{{ route('dashboard') }}"
           style="font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--muted); text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; margin-bottom:2rem;">
            ← Vissza
        </a>

        <div style="margin-bottom:2.5rem;">
            <p class="section-label">Új foglalás</p>
            <h1 style="font-family:'Cormorant Garamond',serif; font-size:3rem; font-weight:300; color:var(--white);">
                Válassz <em style="font-style:italic; color:var(--gold);">Autót</em>
            </h1>
        </div>

        {{-- HIBAÜZENETEK --}}
        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:1.5rem;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- FORM --}}
        <div style="background:var(--charcoal); border:1px solid var(--border); padding:2.5rem;">
            <form method="POST" action="{{ route('reservations.store') }}">
                @csrf

                {{-- AUTÓ VÁLASZTÓ --}}
                <div class="form-group">
                    <label class="form-label">Autó kiválasztása</label>
                    <select name="car_id" class="form-control" required
                            onchange="updatePrice(this)">
                        <option value="">— Válassz autót —</option>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}"
                                    data-price="{{ $car->daily_price }}"
                                    {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                {{ $car->brand }} {{ $car->model }} —
                                {{ number_format($car->daily_price, 0, ',', ' ') }} Ft/nap
                                ({{ $car->year }}, {{ $car->color }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DÁTUMOK --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Kezdő dátum</label>
                        <input type="date" name="start_date" class="form-control"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('start_date') }}"
                               required
                               onchange="calculatePrice()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Befejező dátum</label>
                        <input type="date" name="end_date" class="form-control"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               value="{{ old('end_date') }}"
                               required
                               onchange="calculatePrice()">
                    </div>
                </div>

                {{-- ÁR KALKULÁTOR --}}
                <div id="price-box" style="display:none; background:var(--graphite); border:1px solid var(--border); padding:1.5rem; margin-bottom:1.5rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <p style="font-size:.6rem; letter-spacing:.2em; text-transform:uppercase; color:var(--gold); margin-bottom:.25rem;">
                                Kalkulált ár
                            </p>
                            <p id="price-details" style="font-size:.72rem; color:var(--muted);"></p>
                        </div>
                        <div style="font-family:'Cormorant Garamond',serif; font-size:2.5rem; font-weight:300; color:var(--white);">
                            <span id="total-price">0</span>
                            <span style="font-size:.7rem; color:var(--muted); font-family:'DM Mono',monospace;"> Ft</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold"
                        style="width:100%; justify-content:center; padding:1rem;">
                    Foglalás megerősítése
                </button>

            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    let dailyPrice = 0;

    function updatePrice(select) {
        const option = select.options[select.selectedIndex];
        dailyPrice = parseInt(option.dataset.price) || 0;
        calculatePrice();
    }

    function calculatePrice() {
        const start = document.querySelector('[name="start_date"]').value;
        const end   = document.querySelector('[name="end_date"]').value;

        if (!start || !end || dailyPrice === 0) {
            document.getElementById('price-box').style.display = 'none';
            return;
        }

        const days = Math.ceil((new Date(end) - new Date(start)) / (1000 * 60 * 60 * 24));

        if (days <= 0) {
            document.getElementById('price-box').style.display = 'none';
            return;
        }

        const total = days * dailyPrice;

        document.getElementById('price-box').style.display = 'block';
        document.getElementById('price-details').textContent =
            days + ' nap × ' + dailyPrice.toLocaleString('hu-HU') + ' Ft/nap';
        document.getElementById('total-price').textContent =
            total.toLocaleString('hu-HU');
    }
</script>
@endpush

@endsection