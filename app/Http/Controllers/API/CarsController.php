<?php

namespace App\Http\Controllers\API;

use App\Models\Car;
use App\Models\Flight;
use App\Models\Vehicle;
use App\Models\Employee;
use App\Models\Passenger;
use Illuminate\Http\Request;
use App\Models\EmployeeFlight;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;


class CarsController extends Controller
{

    public function getCarsByType(Request $request)
    {
        $request->validate([
            'type' =>  'required|in:0,1',
        ]);

        $cars = Car::where('type', $request->type)

            ->whereDoesntHave('vehicle',function($query) use ($request){
                $query->where('flight_id', $request->flight_id)->where('is_closed','1');
            })
            ->get();


        return response()->json([
            'status' => 'success',
            'data' => $cars,
        ], 200);
    }

    public function getCarsByFlight($flightId)
    {

        $flight = Flight::find($flightId);

        if (!$flight) {
            return response()->json(['message' => 'Flight not found'], 404);
        }
        $cars = $flight->cars()
            ->withCount(['passengers as total_passengers' => function ($query) use ($flightId) {
                $query->whereHas('employeeFlight', function ($query) use ($flightId) {
                    $query->where('flight_id', $flightId);
                });
            }])
            ->withSum(['passengers as total_weight' => function ($query) use ($flightId) {
                $query->whereHas('employeeFlight', function ($query) use ($flightId) {
                    $query->where('flight_id', $flightId);
                });
            }], 'total_weight')
            ->withSum(['passengers as total_pieces' => function ($query) use ($flightId) {
                $query->whereHas('employeeFlight', function ($query) use ($flightId) {
                    $query->where('flight_id', $flightId);
                });
            }], 'number_of_pieces')
            ->get();


        return response()->json([
            'status' => 'success',
            'data' => $cars,
        ], 200);
    }


    public function receivedCar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|exists:flights,id',
            'car_id' => 'required|exists:cars,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $employee = auth('employee')->user();

        if (!$employee) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Unauthorized access.',
            ], 401);
        }

        $vehicle = Vehicle::where('flight_id', $request->flight_id)
            ->where('car_id', $request->car_id)
            ->first();

        if (!$vehicle) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.No matching vehicle found for the given flight and car'),
            ], 404);
        }



        $vehicle->received = true;
        $vehicle->save();

        return response()->json([
            'status' => 'success',
            'message' => __('lang.Car received successfully'),
            'data' => [
                'car_id' => $vehicle->car_id,
                'flight_id' => $vehicle->flight_id,
                'employee' => $employee,
                'is_received' => $vehicle->received,
                'created_at' => $vehicle->created_at,
            ],
        ], 200);
    }


    public function checkCarClosed(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'flight_id' => 'required|exists:flights,id',
            'car_id' => 'required|exists:cars,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $employee = auth('employee')->user();

        if (!$employee) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Unauthorized access.',
            ], 401);
        }

        $vehicle = Vehicle::where('flight_id', $request->flight_id)
            ->where('car_id', $request->car_id)
            ->first();

        if (!$vehicle) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.No matching vehicle found for the given flight and car'),
            ], 404);
        }


        $vehicle->is_closed = true;
        $vehicle->save();

             // Calculate totals for passengers associated with the specific car
             $flight = Flight::with('country', 'city' ,'airline' , 'airport')->find($request->flight_id);

             $employeeIds = EmployeeFlight::where('flight_id', $request->flight_id)->pluck('id')->toArray();
             $carPassengers = Passenger::whereIn('employee_flight_id', $employeeIds)->where('car_id', $request->car_id)->get();
             $totalPassengers = $carPassengers->count();
             $totalWeight = $carPassengers->sum('total_weight');
             $totalPieces = $carPassengers->sum('number_of_pieces');


        return response()->json([
            'status' => 'success',
            'message' => __('lang.Car closed successfully'),
            'data' => [
                "car" => $vehicle->car,
                "vehicle" => $vehicle,
                // 'flight' =>  $vehicle->flight,
                'flight' => $flight,  // Added flight details

                'employee' => $employee,
                'is_closed' => $vehicle->is_closed,
                'created_at' => $vehicle->created_at,
                'totals' => [
                    'total_passengers' => $totalPassengers,
                    'total_weight' => $totalWeight,
                    'total_pieces' => $totalPieces,
                ],
            ],
        ]);
    }
}
