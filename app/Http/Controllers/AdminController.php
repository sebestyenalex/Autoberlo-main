<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Fuel;
use App\Models\Reservation;
use App\Models\Transmission;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
public function dashboard()
{
$stats = [
'total_cars' => Car::count(),
'available_cars' => Car::where('status', 'available')->count(),
'rented_cars' => Car::where('status', 'rented')->count(),
'maintenance_cars' => Car::where('status', 'maintenance')->count(),
'active_reservations' => Reservation::where('status', 'active')->count(),
'pending_reservations' => Reservation::where('status', 'pending')->count(),
'total_users' => User::where('is_admin', false)->count(),
'total_revenue' => Reservation::whereIn('status', ['active', 'completed'])->sum('total_price'),
];

$recent_reservations = Reservation::with(['user', 'car'])
->orderBy('created_at', 'desc')
->take(8)
->get();

return view('admin.dashboard', compact('stats', 'recent_reservations'));
}

public function cars(Request $request)
{
$query = Car::with(['transmission', 'fuel']);

if ($request->filled('status')) {
$query->where('status', $request->status);
}

if ($request->filled('search')) {
$query->where(function ($q) use ($request) {
$q->where('brand', 'like', '%' . $request->search . '%')
->orWhere('model', 'like', '%' . $request->search . '%')
->orWhere('license_plate', 'like', '%' . $request->search . '%');
});
}

$cars = $query->orderBy('brand')->get();

return view('admin.cars', compact('cars'));
}

public function carCreate()
{
$transmissions = Transmission::all();
$fuels = Fuel::all();
$locations = \App\Models\Location::all(); 
return view('admin.car-create', compact('transmissions', 'fuels', 'locations'));
}

public function carStore(Request $request)
{
$request->validate([
'brand' => 'required|string|max:100',
'model' => 'required|string|max:100',
'year' => 'required|integer|min:1990|max:' . date('Y'),
'license_plate' => 'required|string|unique:cars',
'color' => 'required|string',
'seats' => 'required|integer|min:1|max:9',
'daily_price' => 'required|integer|min:1000',
'transmission_id' => 'required|exists:transmissions,id',
'fuel_id' => 'required|exists:fuels,id',
'description' => 'nullable|string',
'status' => 'required|in:available,maintenance',
'location_id' => 'required|exists:locations,id',
'image' => 'nullable|image|max:2048',
]);

$imagePath = null;
if ($request->hasFile('image')) {
$imagePath = $request->file('image')->store('images/cars', 'public');
}

Car::create([
'brand' => $request->brand,
'model' => $request->model,
'year' => $request->year,
'license_plate' => $request->license_plate,
'color' => $request->color,
'seats' => $request->seats,
'daily_price' => $request->daily_price,
'transmission_id' => $request->transmission_id,
'fuel_id' => $request->fuel_id,
'description' => $request->description,
'status' => $request->status,
'location_id' => $request->location_id,
'image' => $imagePath,
]);

return redirect()->route('admin.cars')
->with('success', 'Autó sikeresen hozzáadva.');
}

public function carUpdateStatus(Request $request, Car $car)
{
$request->validate([
'status' => 'required|in:available,rented,maintenance',
]);

$car->update(['status' => $request->status]);

return back()->with('success', 'Autó státusza frissítve.');
}

public function carDestroy(Car $car)
{
if ($car->reservations()->whereIn('status', ['pending', 'active'])->exists()) {
return back()->with('error', 'Nem törölhető: aktív foglalás tartozik ehhez az autóhoz.');
}

$car->delete();

return back()->with('success', 'Autó törölve.');
}

public function reservations(Request $request)
{
$query = Reservation::with(['user', 'car']);

if ($request->filled('status')) {
$query->where('status', $request->status);
}

$reservations = $query->orderBy('created_at', 'desc')->get();
$pending_count = Reservation::where('status', 'pending')->count();

return view('admin.reservations', compact('reservations', 'pending_count'));
}

public function reservationApprove(Reservation $reservation)
{
if ($reservation->status !== 'pending') {
return back()->with('error', 'Csak függő foglalást lehet jóváhagyni.');
}

$reservation->update(['status' => 'active']);
$reservation->car->update(['status' => 'rented']);

return back()->with('success', 'Foglalás jóváhagyva.');
}

public function reservationComplete(Reservation $reservation)
{
if ($reservation->status !== 'active') {
return back()->with('error', 'Csak aktív foglalást lehet lezárni.');
}

$reservation->update(['status' => 'completed']);
$reservation->car->update(['status' => 'available']);

return back()->with('success', 'Foglalás lezárva, autó visszakerült a szabad flottába.');
}

public function reservationCancel(Reservation $reservation)
{
if (in_array($reservation->status, ['completed', 'cancelled'])) {
return back()->with('error', 'Ezt a foglalást már nem lehet lemondani.');
}

$reservation->update(['status' => 'cancelled']);

if ($reservation->car->status === 'rented') {
$reservation->car->update(['status' => 'available']);
}

return back()->with('success', 'Foglalás lemondva.');
}

public function users(Request $request)
{
$query = User::withCount('reservations')->where('is_admin', false);

if ($request->filled('search')) {
$query->where(function ($q) use ($request) {
$q->where('name', 'like', '%' . $request->search . '%')
->orWhere('email', 'like', '%' . $request->search . '%');
});
}

$users = $query->orderBy('created_at', 'desc')->get();

return view('admin.users', compact('users'));
}

public function userDestroy(User $user)
{
if ($user->is_admin) {
return back()->with('error', 'Admin felhasználót nem lehet törölni.');
}

$user->reservations()->whereIn('status', ['pending', 'active'])->each(function ($res) {
$res->update(['status' => 'cancelled']);
$res->car->update(['status' => 'available']);
});

$user->delete();

return back()->with('success', 'Felhasználó törölve.');
}
public function approveReservation($id) {
    $reservation = Reservation::findOrFail($id);
    $reservation->status = 'active'; // Vagy 'approved'
    $reservation->save();
    return back()->with('success', 'Foglalás elfogadva!');
}

public function rejectReservation($id) {
    $reservation = Reservation::findOrFail($id);
    $reservation->status = 'cancelled';
    $reservation->save();
    return back()->with('error', 'Foglalás elutasítva!');
}
public function storeCar(Request $request) {
    $validated = $request->validate([
        'brand' => 'required',
        'model' => 'required',
        'price_per_day' => 'required|numeric',
        'fuel_id' => 'required',
        'transmission_id' => 'required',
    ]);

    Car::create($validated);
    return redirect()->route('admin.cars')->with('success', 'Autó hozzáadva!');
}
public function carUpdatePrice(Request $request, Car $car)
{
    $request->validate([
        'daily_price' => 'required|integer|min:1000',
    ]);

    $car->update(['daily_price' => $request->daily_price]);

    return back()->with('success', 'Ár frissítve!');
}



}

