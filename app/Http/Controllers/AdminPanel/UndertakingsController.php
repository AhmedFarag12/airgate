<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Undertaking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class UndertakingsController extends Controller
{
    public function index(Request $request)
    {
        $flights = Flight::orderBy('flight_date', 'desc')
            ->orderBy('flight_number')
            ->get();

        // If flight is selected, get undertakings for all cars in that flight
        if ($request->has('flight_id')) {
            $selectedFlight = Flight::findOrFail($request->flight_id);

            $undertakingsBycar = Undertaking::with([
                'car',
                'flight',
                'employee',
                'loader',
                'operator'
            ])
                ->where('flight_id', $request->flight_id)
                ->get()
                ->groupBy('car_id');
        } else {
            $selectedFlight = null;
            $undertakingsBycar = collect([]);
        }

        return view('AdminPanel.undertakings.index', compact(
            'flights',
            'undertakingsBycar',
            'selectedFlight'
        ));
    }

    public function destroy($id)
    {
        $undertaking = Undertaking::findOrFail($id);
        $undertaking->delete();

        return redirect()->route('undertakings.index')
            ->with('success', 'Undertaking deleted successfully');
    }



    public function downloadCarPdf($carId, $flightId)
    {
        $flight = Flight::findOrFail($flightId);
        $undertakings = Undertaking::where('car_id', $carId)
            ->where('flight_id', $flightId)
            ->with(['employee', 'car', 'loader', 'operator'])
            ->get();

        if ($undertakings->isEmpty()) {
            return back()->with('error', 'No data found');
        }

        $pdf = PDF::loadView('Pdf.car-undertakings', [
            'undertakings' => $undertakings,
            'flight' => $flight,
            'car' => $undertakings->first()->car
        ]);

        $filename = "flight-{$flight->flight_number}-car-{$undertakings->first()->car->truck_number}.pdf";
        return $pdf->download($filename);
    }

}
