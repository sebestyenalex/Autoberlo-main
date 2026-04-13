@extends('layouts.app')
@section('title', 'Autó beadása — DriveElite')

@section('content')
<div style="min-height:100vh; padding: 7rem 3rem 3rem;">
    <div class="container" style="max-width:800px;">

        <a href="{{ route('dashboard') }}"
           style="font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--muted); text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; margin-bottom:2rem;">
            ← Vissza a dashboardra
        </a>

        <div style="margin-bottom:2.5rem;">
            <p class="section-label">Saját jármű</p>
            <h1 style="font-family:'Cormorant Garamond',serif; font-size:3rem; font-weight:300; color:var(--white); line-height:1.1;">
                Jármű <em style="font-style:italic; color:var(--gold);">hozzáadása</em>
            </h1>
            <p style="font-size:.72rem; color:var(--muted); margin-top:1rem; line-height:1.8;">
                Add meg a járműved adatait és feltöltés után azonnal megjelenik a flottában.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:1.5rem;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- 1. ALAPADATOK --}}
            <div style="background:var(--charcoal); border:1px solid var(--border); padding:2rem; margin-bottom:2px;">
                <p style="font-size:.6rem; letter-spacing:.25em; text-transform:uppercase; color:var(--gold); margin-bottom:1.5rem;">1 — Alapadatok</p>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Márka *</label>
                        <input type="text" name="brand" class="form-control" placeholder="pl. Toyota" value="{{ old('brand') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modell *</label>
                        <input type="text" name="model" class="form-control" placeholder="pl. Corolla 1.6" value="{{ old('model') }}" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Gyártási év *</label>
                        <input type="number" name="year" class="form-control" placeholder="pl. 2020" min="1990" max="{{ date('Y') }}" value="{{ old('year') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Rendszám *</label>
                        <input type="text" name="license_plate" class="form-control" placeholder="pl. ABC-123" value="{{ old('license_plate') }}" required>
                    </div>
                </div>
            </div>

            {{-- 2. RÉSZLETEK --}}
            <div style="background:var(--charcoal); border:1px solid var(--border); border-top:none; padding:2rem; margin-bottom:2px;">
                <p style="font-size:.6rem; letter-spacing:.25em; text-transform:uppercase; color:var(--gold); margin-bottom:1.5rem;">2 — Részletek</p>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Szín *</label>
                        <input type="text" name="color" class="form-control" placeholder="pl. Fehér" value="{{ old('color') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Férőhelyek *</label>
                        <select name="seats" class="form-control" required>
                            <option value="">Válassz</option>
                            @foreach([2,4,5,6,7,8,9] as $s)
                                <option value="{{ $s }}" {{ old('seats') == $s ? 'selected' : '' }}>{{ $s }} utas</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Napi ár (Ft) *</label>
                        <input type="number" name="daily_price" class="form-control" placeholder="pl. 15000" min="1000" value="{{ old('daily_price') }}" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label class="form-label">Sebességváltó *</label>
                        <select name="transmission_id" class="form-control" required>
                            <option value="">Válassz</option>
                            @foreach($transmissions as $t)
                                <option value="{{ $t->id }}" {{ old('transmission_id') == $t->id ? 'selected' : '' }}>
                                    {{ $t->transmission }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Üzemanyag *</label>
                        <select name="fuel_id" class="form-control" required>
                            <option value="">Válassz</option>
                            @foreach($fuels as $f)
                                <option value="{{ $f->id }}" {{ old('fuel_id') == $f->id ? 'selected' : '' }}>
                                    {{ $f->fuel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- 3. LEÍRÁS --}}
            <div style="background:var(--charcoal); border:1px solid var(--border); border-top:none; padding:2rem; margin-bottom:2px;">
                <p style="font-size:.6rem; letter-spacing:.25em; text-transform:uppercase; color:var(--gold); margin-bottom:1.5rem;">3 — Leírás</p>

                <div class="form-group">
                    <label class="form-label">Autó leírása</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Írj pár mondatot az autódról — állapot, extra felszereltség...">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- 4. KÉP --}}
            <div style="background:var(--charcoal); border:1px solid var(--border); border-top:none; padding:2rem; margin-bottom:2px;">
                <p style="font-size:.6rem; letter-spacing:.25em; text-transform:uppercase; color:var(--gold); margin-bottom:1.5rem;">4 — Fotó</p>

                <div class="form-group">
                    <label class="form-label">Autó képe</label>
                    <input type="file" name="image" class="form-control" accept="image/*" style="padding:.75rem; cursor:pointer;">
                    <p style="font-size:.6rem; color:var(--muted); margin-top:.5rem;">JPG, PNG vagy WEBP. Max. 2MB.</p>
                </div>

                <div id="preview-box" style="display:none; margin-top:1rem;">
                    <img id="preview-img" src="" style="width:100%; max-height:220px; object-fit:cover; border:1px solid var(--border);">
                </div>
            </div>

            {{-- 5. GOMB --}}
            <div style="background:var(--charcoal); border:1px solid var(--border); border-top:none; padding:2rem;">
                <div style="margin-bottom:1.5rem;">
                    <label style="display:flex; align-items:flex-start; gap:.75rem; font-size:.65rem; color:var(--muted); cursor:pointer; line-height:1.6;">
                        <input type="checkbox" name="terms" required style="accent-color:var(--gold); margin-top:2px; flex-shrink:0;">
                        Elfogadom hogy az autóm adatai megjelennek a DriveElite platformon és hozzájárulok hogy más felhasználók bérelhessék.
                    </label>
                </div>

                <button type="submit" class="btn btn-gold" style="width:100%; justify-content:center; padding:1rem;">
                    Autó feltöltése a flottába
                </button>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
    document.querySelector('input[name="image"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('preview-box').style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush

@endsection