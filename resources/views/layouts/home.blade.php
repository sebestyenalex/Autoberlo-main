@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col text-center">
        <h1 class="display-4">Válassz egy autót a bérléshez!</h1>
        <p class="lead">Minőségi gépjárművek, kedvező áron.</p>
    </div>
</div>

<div class="row">
    @forelse($cars as $car)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm car-card">
                <img src="https://via.placeholder.com/300x200?text=Auto+Kép" class="card-img-top" alt="auto">
                <div class="card-body">
                    <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                    <p class="card-text text-muted">Státusz:
                        @if($car->is_available)
                            <span class="badge bg-success">Elérhető</span>
                        @else
                            <span class="badge bg-danger">Foglalt</span>
                        @endif
                    </p>
                    <h4 class="text-primary">{{ number_format($car->daily_price, 0, ',', ' ') }} Ft <small class="text-muted">/ nap</small></h4>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <button class="btn btn-primary w-100 {{ !$car->is_available ? 'disabled' : '' }}">
                        {{ $car->is_available ? 'Lefoglalás most' : 'Jelenleg nem elérhető' }}
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                Jelenleg nincs feltöltött autónk az adatbázisban.
            </div>
        </div>
    @endforelse
</div>
@endsection