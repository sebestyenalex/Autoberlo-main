<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Fuel;
use App\Models\Transmission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('max_price')) {
            $query->where('daily_price', '<=', $request->max_price);
        }
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        $cars = $query->get();
        $brands = Car::distinct()->pluck('brand');

        return view('cars.index', compact('cars', 'brands'));
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    public function submit()
    {
        $transmissions = Transmission::all();
        $fuels = Fuel::all();

        return view('cars.submit', compact('transmissions', 'fuels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1990|max:'.date('Y'),
            'license_plate' => 'required|string|unique:cars',
            'color' => 'required|string',
            'seats' => 'required|integer',
            'daily_price' => 'required|integer|min:1000',
            'transmission_id' => 'required|exists:transmissions,id',
            'fuel_id' => 'required|exists:fuels,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('images/cars', 'public');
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
            'image' => $imagePath,
            'status' => 'available',
            'location' => $request->location ?? 'bp-belvaros',
        ]);

        return redirect()->route('cars.index')
            ->with('success', 'Autód sikeresen feltöltve a flottába!');
    }

    public function adminIndex()
    {
        $cars = Car::latest()->get();

        return view('admin.car.index', compact('cars'));
    }
}
