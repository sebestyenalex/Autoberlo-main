@extends('admin.layout')
@section('title', 'Új autó — Admin')

@section('content')

    <div class="page-header">
        <div>
            <p class="page-label">Kezelés</p>
            <h1 class="page-title">Új autó</h1>
        </div>
        <a href="{{ route('admin.cars') }}" class="btn btn-ghost">← Vissza</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

            <div class="form-group">
                <label class="form-label">Márka</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Modell</label>
                <input type="text" name="model" class="form-control" value="{{ old('model') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Évjárat</label>
                <input type="number" name="year" class="form-control" min="1990" max="{{ date('Y') }}"
                    value="{{ old('year') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Rendszám</label>
                <input type="text" name="license_plate" class="form-control" value="{{ old('license_plate') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Szín</label>
                <input type="text" name="color" class="form-control" value="{{ old('color') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ülőhelyek száma</label>
                <input type="number" name="seats" class="form-control" min="1" max="9" value="{{ old('seats') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ár / nap (Ft)</label>
                <input type="number" name="daily_price" class="form-control" min="1000" value="{{ old('daily_price') }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Váltó</label>
                <select name="transmission_id" class="form-control" required>
                    <option value="">Válassz...</option>
                    @foreach($transmissions as $t)
                        <option value="{{ $t->id }}" {{ old('transmission_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->transmission }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Üzemanyag</label>
                <select name="fuel_id" class="form-control" required>
                    <option value="">Válassz...</option>
                    @foreach($fuels as $f)
                        <option value="{{ $f->id }}" {{ old('fuel_id') == $f->id ? 'selected' : '' }}>
                            {{ $f->fuel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Státusz</label>
                <select name="status" class="form-control" required>
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Elérhető</option>
                    <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Szerviz</option>
                </select>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label">Leírás</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label">Kép (max 2MB)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

        </div>

        <div class="form-group">
            <label class="form-label">Helyszín</label>
            <select name="location_id" class="form-control" required>
                <option value="">Válassz helyszínt...</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-gold" style="margin-top:1rem;">+ Autó mentése</button>
        <div class="form-group">
            <label class="form-label">Helyszín</label>
            <select name="location_id" class="form-control" required>
                <option value="">Válassz helyszínt...</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>


@endsection