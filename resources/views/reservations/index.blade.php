@extends('layouts.app')

@section('content')
<div class="container">
<div class="section-header">
<div>
<p class="section-label">Történet</p>
<h2 style="font-size:1.8rem">Legutóbbi Foglalások</h2>
</div>
<a href="{{ route('cars.index') }}" class="btn btn-gold">+ Új foglalás</a>
</div>

@if(session('success'))
<div class="alert-success">{{ session('success') }}</div>
@endif

<table class="table">
<thead>
<tr>
<th>#</th>
<th>Autó</th>
<th>Kezdés</th>
<th>Visszahozatal</th>
<th>Összeg</th>
<th>Státusz</th>
<th>Műveletek</th>
</tr>
</thead>
<tbody>
@forelse($reservations as $reservation)
<tr>
<td>{{ $reservation->id }}</td>
<td>{{ $reservation->car->brand }} {{ $reservation->car->model }}</td>
<td>{{ $reservation->start_date }}</td>
<td>{{ $reservation->end_date }}</td>
<td>{{ number_format($reservation->total_price, 0, ',', ' ') }} Ft</td>
<td>{{ $reservation->status }}</td>
<td>
<form method="POST" action="{{ route('bookings.destroy', $reservation) }}">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-ghost">Törlés</button>
</form>
</td>
</tr>
@empty
<tr>
<td colspan="7">Még nincs foglalásod.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
@endsection
