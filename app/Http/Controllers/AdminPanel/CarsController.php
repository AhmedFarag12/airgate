<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Car;
use App\Models\Flight;
use App\Models\Vehicle;
use App\Models\Passenger;
use Illuminate\Http\Request;
use App\Models\EmployeeFlight;
use GuzzleHttp\Promise\Create;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateCarRequest;
use App\Http\Requests\AdminPanel\UpdateCarRequest;

class CarsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view cars')->only('index');
        $this->middleware('permission:create cars')->only('create', 'store');
        $this->middleware('permission:update cars')->only('edit', 'update');
        $this->middleware('permission:delete cars')->only('destroy');
    }

    public function index()
    {
        $cars = Car::all();
        return view('AdminPanel.cars.index', get_defined_vars());
    }
    public function create()
    {
        return view('AdminPanel.cars.create');
    }

    public function store(CreateCarRequest $request)
    {
        $car = Car::create($request->validated());
        return redirect()->route('cars.index')->with('success', __('lang.created'));
    }

    public function edit(Car $car)
    {
        return view('AdminPanel.cars.edit', get_defined_vars());
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        $car->update($request->validated());
        return redirect()->route('cars.index')->with('success', __('lang.updated'));
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')->with('success', __('lang.deleted'));
    }

    // public function showData(Car $car)
    // {
    //     $flights = Flight::all();
    //     $employeeIds = EmployeeFlight::when(request()->flight_id,function($query){$query->where('flight_id',request()->flight_id);})
    //         ->pluck('id')
    //         ->toArray();


    //     $carPassengers = Passenger::whereIn('employee_flight_id', $employeeIds)
    //         ->where('car_id', $car->id)
    //         ->get();

    //     $vehicle = Vehicle::where('car_id', $car->id)
    //         ->when(request()->flight_id,function($query){$query->where('flight_id',request()->flight_id);})
    //         ->first();


    //     $totalPassengers = $carPassengers->count();
    //     $totalWeight = $carPassengers->sum('total_weight');
    //     $totalPieces = $carPassengers->sum('number_of_pieces');



    //     return view('AdminPanel.cars.data', compact('car', 'carPassengers', 'vehicle', 'totalPassengers', 'totalWeight', 'totalPieces'));
    // }

    public function showData(Car $car, Request $request)
{
    $flights = Flight::whereHas('vehicles', function($query) use ($car) {
        $query->where('car_id', $car->id);
    })->orderBy('flight_date', 'desc')->get();

    if (!$request->has('flight_id')) {
        return view('AdminPanel.cars.data', compact('car', 'flights', 'request'));
    }

    $flight = Flight::with('airline')->findOrFail($request->flight_id);

    $employeeIds = EmployeeFlight::where('flight_id', $request->flight_id)
        ->pluck('id')
        ->toArray();

    $carPassengers = Passenger::whereIn('employee_flight_id', $employeeIds)
        ->where('car_id', $car->id)
        ->get();

    $vehicle = Vehicle::where('car_id', $car->id)
        ->where('flight_id', $request->flight_id)
        ->first();

    $totalPassengers = $carPassengers->count();
    $totalWeight = $carPassengers->sum('total_weight');
    $totalPieces = $carPassengers->sum('number_of_pieces');

    return view('AdminPanel.cars.data', compact(
        'car',
        'flights',
        'flight',
        'carPassengers',
        'vehicle',
        'totalPassengers',
        'totalWeight',
        'totalPieces',
        'request'
    ));
}
}
