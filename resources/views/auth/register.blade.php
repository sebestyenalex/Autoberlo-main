@extends('layouts.app')
@section('title', 'Regisztráció — DriveElite')

@section('content')
<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding: 6rem 1.5rem 3rem;">

    <div style="width:100%; max-width:440px;">

        {{-- FEJLÉC --}}
        <div style="text-align:center; margin-bottom:2.5rem;">
            <p class="section-label" style="margin-bottom:.5rem;">Csatlakozz hozzánk</p>
            <h1 style="font-family:'Cormorant Garamond',serif; font-size:2.8rem; font-weight:300; color:var(--white); line-height:1.1;">
                Új <em style="font-style:italic; color:var(--gold);">Fiók</em>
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

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Teljes név</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Kovács János"
                           value="{{ old('name') }}"
                           required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Email cím</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="pelda@email.hu"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Jelszó</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Min. 8 karakter"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Jelszó megerősítése</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Telefonszám</label>
                    <input type="tel" name="phone_number" class="form-control"
                        placeholder="+36 30 123 4567" value="{{ old('phone_number') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Jogosítvány száma</label>
                    <input type="text" name="license_number" class="form-control"
                        placeholder="AB-123456" value="{{ old('license_number') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Születési dátum</label>
                    <input type="date" name="birth_date" class="form-control"
                        value="{{ old('birth_date') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Lakcím</label>
                    <input type="text" name="address" class="form-control"
                        placeholder="1051 Budapest, Példa utca 1."
                        value="{{ old('address') }}">
                </div>

                    <div style="margin-bottom:2rem;"> ← ÁSZF checkbox

                <div style="margin-bottom:2rem;">
                    <label style="display:flex; align-items:flex-start; gap:.75rem; font-size:.65rem; color:var(--muted); cursor:pointer; line-height:1.6;">
                        <input type="checkbox" name="terms" required
                               style="accent-color:var(--gold); margin-top:2px; flex-shrink:0;">
                        Elfogadom az
                        <a href="#" style="color:var(--gold); text-decoration:none;">Általános Szerződési Feltételeket</a>
                        és az
                        <a href="#" style="color:var(--gold); text-decoration:none;">Adatvédelmi szabályzatot</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-gold" style="width:100%; justify-content:center; padding:.9rem;">
                    Fiók létrehozása
                </button>
            </form>

        </div>

        {{-- LOGIN LINK --}}
        <p style="text-align:center; margin-top:1.5rem; font-size:.68rem; color:var(--muted);">
            Már van fiókod?
            <a href="{{ route('login') }}"
               style="color:var(--gold); text-decoration:none; margin-left:.25rem;">
                Lépj be itt →
            </a>
        </p>

    </div>
</div>
@endsection
