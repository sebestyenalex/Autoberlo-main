<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
public function index()
{
$reservations = Reservation::where('user_id', Auth::id())
->with('car')
->orderBy('created_at', 'desc')
->get();

return view('reservations.index', compact('reservations'));
}

public function create()
{
$cars = Car::where('status', 'available')->get();
return view('reservations.create', compact('cars'));
}

public function store(Request $request)
{
$request->validate([
'car_id' => 'required|exists:cars,id',
'start_date' => 'required|date|after_or_equal:today',
'end_date' => 'required|date|after:start_date',
]);

$car = Car::findOrFail($request->car_id);

$days = \Carbon\Carbon::parse($request->start_date)
->diffInDays($request->end_date);

$total_price = $days * $car->daily_price;

Reservation::create([
'user_id' => Auth::id(),
'car_id' => $request->car_id,
'start_date' => $request->start_date,
'end_date' => $request->end_date,
'total_price' => $total_price,
'status' => 'pending',
]);

$car->update(['status' => 'rented']);

return redirect()->route('dashboard')
->with('success', 'Foglalás sikeresen létrehozva!');
}

public function destroy(Reservation $reservation)
{
$reservation->car->update(['status' => 'available']);
$reservation->delete();

return redirect()->route('bookings.index')
->with('success', 'Foglalás törölve!');
}
public function adminIndex()
    {
        $reservation =Reservation::with('car','user')->latest()->get();
        return view('admin.reservations.index',compact('reservations'));
    }
}