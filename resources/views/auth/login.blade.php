@extends('layouts.app')
@section('title', 'Belépés — DriveElite')

@section('content')
<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding: 6rem 1.5rem 3rem;">

    <div style="width:100%; max-width:440px;">

        {{-- FEJLÉC --}}
        <div style="text-align:center; margin-bottom:2.5rem;">
            <p class="section-label" style="margin-bottom:.5rem;">Üdvözlünk vissza</p>
            <h1 style="font-family:'Cormorant Garamond',serif; font-size:2.8rem; font-weight:300; color:var(--white); line-height:1.1;">
                Jelentkezz <em style="font-style:italic; color:var(--gold);">Be</em>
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

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email cím</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="pelda@email.hu"
                           value="{{ old('email') }}"
                           required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Jelszó</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
                    <label style="display:flex; align-items:center; gap:.5rem; font-size:.65rem; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="remember"
                               style="accent-color:var(--gold);">
                        Emlékezz rám
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           style="font-size:.65rem; color:var(--muted); text-decoration:none; letter-spacing:.1em;"
                           onmouseover="this.style.color='var(--gold)'"
                           onmouseout="this.style.color='var(--muted)'">
                            Elfelejtett jelszó?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-gold" style="width:100%; justify-content:center; padding:.9rem;">
                    Belépés
                </button>
            </form>

        </div>

        {{-- REGISZTRÁCIÓ LINK --}}
        <p style="text-align:center; margin-top:1.5rem; font-size:.68rem; color:var(--muted);">
            Még nincs fiókod?
            <a href="{{ route('register') }}"
               style="color:var(--gold); text-decoration:none; margin-left:.25rem;">
                Regisztrálj itt →
            </a>
        </p>

    </div>
</div>
@endsection
