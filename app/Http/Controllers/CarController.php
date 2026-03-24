<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cars = Car::with('user')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'editor']);
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['admin', 'editor']);

        $request->validate([
            'reg_number' => 'required|string|max:255|unique:cars',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
        ]);

        Car::create([
            'reg_number' => $request->reg_number,
            'brand' => $request->brand,
            'model' => $request->model,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('cars.index')->with('success', 'Car added successfully.');
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $this->authorizeRole(['admin', 'editor']);
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $this->authorizeRole(['admin', 'editor']);

        $request->validate([
            'reg_number' => 'required|string|max:255|unique:cars,reg_number,' . $car->id,
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
        ]);

        $car->update($request->all());
        return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        $this->authorizeRole(['admin']);

        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }

    private function authorizeRole($roles)
    {
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Unauthorized action.');
        }
    }
}
