@extends('admin.layout')
@section('title', 'Felhasználók — Admin')

@section('content')

<div class="page-header">
    <div>
        <p class="page-label">Kezelés</p>
        <h1 class="page-title">Felhasználók</h1>
    </div>
    <span style="font-size:.65rem; color:var(--muted);">{{ $users->count() }} regisztrált felhasználó</span>
</div>

{{-- KERESÉS --}}
<form method="GET" action="{{ route('admin.users') }}" class="search-bar">
    <div>
        <label class="form-label">Keresés</label>
        <input type="text" name="search" class="form-control"
               placeholder="Név vagy email..."
               value="{{ request('search') }}">
    </div>
    <button type="submit" class="btn btn-gold">Keresés</button>
    @if(request('search'))
        <a href="{{ route('admin.users') }}" class="btn btn-ghost">Törlés</a>
    @endif
</form>

{{-- FELHASZNÁLÓK TÁBLÁZAT --}}
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Név</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Jogosítvány</th>
            <th>Foglalások</th>
            <th>Regisztráció</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    <strong style="color:var(--white);">{{ $user->name }}</strong>
                    @if($user->is_admin)
                        <span class="badge badge-gold" style="margin-left:.5rem;">Admin</span>
                    @endif
                </td>
                <td style="color:var(--muted);">{{ $user->email }}</td>
                <td>{{ $user->phone_number ?? '—' }}</td>
                <td>{{ $user->license_number ?? '—' }}</td>
                <td>
                    <span style="color:var(--gold);">{{ $user->reservations_count }}</span>
                    <span style="color:var(--muted); font-size:.6rem;"> db</span>
                </td>
                <td style="color:var(--muted);">
                    {{ $user->created_at->format('Y. m. d.') }}
                </td>
                <td>
                    @if(!$user->is_admin)
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Biztosan törlöd {{ $user->name }} felhasználót?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Törlés</button>
                        </form>
                    @else
                        <span style="font-size:.58rem; color:var(--muted);">—</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center; color:var(--muted); padding:2rem;">
                    Nincs felhasználó.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection