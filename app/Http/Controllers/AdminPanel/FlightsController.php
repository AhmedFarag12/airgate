<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Flight;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\FlightRequest;
use App\Models\AirLines;
use App\Models\Airport;
use App\Models\Passenger;

class FlightsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view flights')->only('index');
        $this->middleware('permission:create flights')->only('create', 'store');
        $this->middleware('permission:update flights')->only('edit', 'update');
        $this->middleware('permission:delete flights')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $flights = Flight::all();
        $airports = Airport::all();
        $airlines = AirLines::all();
        return view('AdminPanel.flights.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::all();
        $airports = Airport::all();
        $airlines = AirLines::all();
        return view('AdminPanel.flights.create', compact('countries', 'airports', 'airlines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FlightRequest $request)
    {
        $data = $request->validated();
        $data['remaining'] = $data['passengers'];
        $flight = Flight::create($data);
        return redirect()->route('flights.index')->with('success', __('lang.created'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flight $flight)
    {
        $countries = Country::all();
        $airports = Airport::all();
        $airlines = AirLines::all();
        return view('AdminPanel.flights.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FlightRequest $request, Flight $flight)
    {

        // Retrieve the validated data from the request
        $data = $request->validated();
        $data['remaining'] = $flight->remaining;
        $newPassengerCount = $data['passengers'];
        $currentPassengerCount = $flight->passengers;
        $difference = $newPassengerCount - $currentPassengerCount;
        if ($difference != 0) {
            if ($flight->remaining < abs($difference) &&  $difference < 0) {
                $data['remaining'] = 0;
            } else {
                $data['remaining'] += $difference;
            }
        }
        $flight->update($data);

        return redirect()->route('flights.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flight $flight)
    {
        $flight->delete();
        return redirect()->route('flights.index')->with('success', __('lang.deleted'));
    }

    public function showPassengers(Flight $flight)
    {


        if (!$flight) {
            return redirect()->back()->withErrors('Flight not found.');
        }
        // Fetch passengers related to the flight
        $passengers = $flight->passengerData()->with('luggage')->get();
        // $passengers->load('luggage');

          // Calculate total weight and total pieces
        $totalWeight = $passengers->sum('total_weight');
        $totalPieces = $passengers->sum('number_of_pieces');


        // Return the Blade view with passengers
        return view('AdminPanel.flights.passengers', get_defined_vars());
    }





}
