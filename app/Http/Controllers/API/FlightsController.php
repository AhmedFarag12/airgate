<?php

namespace App\Http\Controllers\API;

use App\Models\Time;
use App\Models\Flight;
use App\Models\Setting;
use App\Models\Undertaking;
use Illuminate\Http\Request;
use App\Models\EmployeeFlight;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Traits\FlightStatusTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class FlightsController extends Controller
{
    use FlightStatusTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $flights = Flight::query()
            ->when($request->has('airport_id'), function ($query) use ($request) {
                return $query->where('airport_id', $request->input('airport_id'));
            })
            ->when($request->has('airline_id'), function ($query) use ($request) {
                return $query->where('airline_id', $request->input('airline_id'));
            })
            ->when($request->has('country_id'), function ($query) use ($request) {
                return $query->where('country_id', $request->input('country_id'));
            })
            ->when($request->has('city_id'), function ($query) use ($request) {
                return $query->where('city_id', $request->input('city_id'));
            })
            ->when($request->has('flight_date'), function ($query) use ($request) {
                return $query->whereDate('flight_date', $request->input('flight_date'));
            })
            ->when($request->has('time'), function ($query) use ($request) {
                return $query->where('time', $request->input('time'));
            })
            ->when($request->has('flight_number'), function ($query) use ($request) {
                return $query->where('flight_number', $request->input('flight_number'));
            })

            ->with(['airport', 'airline', 'country', 'city'])
            ->orderBy($request->get('sort_by', 'flight_date'), $request->get('sort_direction', 'asc'))
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'status' => 'success',
            'data' => $flights,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $flight = Flight::with(['airport', 'airline', 'country', 'city'])->find($id);
        $settingsData = Setting::first();
        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => trans('lang.No flight found'),
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $flight,
            'settings' => $settingsData,
            // 'passenger_count' => $flight->passenger_count,
            // 'number_of_pieces' => $flight->total_pieces,
            // 'total_weight' => $flight->total_weight,



        ], 200);
    }

    public function searchFlight(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'flight_number' => 'required|string',
            'flight_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors(),
            ], 422);
        }

        $flight = Flight::with(['airport', 'airline', 'country', 'city'])
            ->where('flight_number', $request->input('flight_number'))
            ->whereDate('flight_date', $request->input('flight_date'))
            ->first();

        $settingsData = Setting::first();

        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => trans('lang.No flight found with the provided flight number and date'),
            ], 404);
        }



        return response()->json([
            'status' => 'success',
            'flight' => $flight,
            'settings' => $settingsData,
            // 'passenger_count' => $flight->passenger_count,
            // 'number_of_pieces' => $flight->total_pieces,
            // 'total_weight' => $flight->total_weight,


        ], 200);
    }

    public function supervisorUpdateStatus(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
        ]);

        $flight = Flight::findOrFail($request->flight_id);
        $employee = auth('employee')->user();

        if ($employee->job_title === "0" && $employee->is_supervisor === 1) {

            $this->updateStatus($flight);
            $flight->save();
            return response()->json([
                'status' => 'success',
                'message' => __('lang.Flight status updated successfully by the Supervisor and in the Car'),
                'flight' => [
                    'id' => $flight->id,
                    'status' => $flight->status,
                    'status_label' => $flight->status_label,
                    'data' => $flight
                ],
            ], 200);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.Unauthorized. Only supervisors can update flight status'),
            ], 403);
        }
    }

    public function updateFlightCompletion(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
        ]);
        $flight = Flight::findOrFail($request->flight_id);


        $isEmployeeOnFlight = EmployeeFlight::where('flight_id', $flight->id)->where('employee_id', auth('employee')->id())->update([
            'is_completed' => 1
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Flight completed successfully',
        ], 200);
    }


    // 2 to 3
    public function changeFlightStatus(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'delivery_date' => 'required|',
            'delivery_time' => 'required|',
        ]);


        $flight = Flight::where('id', $request->flight_id)
            ->where('status', '2')
            ->first();

        // Check if flight is found
        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Flight with ID ' . $request->flight_id . ' not found or is not in status 3.',
            ], 404);
        }



        // Retrieve the flight
        // $flight = Flight::where('status', '2')->findOrFail($request->flight_id);

        $time = Time::create([
            'flight_id' =>     $flight->id,
            'delivery_date' => $request->delivery_date,
            'delivery_time' => $request->delivery_time,
            'status' => '3',
        ]);

        // Change the flight status to 2
        $flight->status = '3';
        $flight->save();
        $this->notifyEmployee($flight);

        return response()->json([
            'status' => 'success',
            'message' => __('lang.Flight status updated successfully, Inspected and delivered to airline employee'),
            'flight' => $flight->load(['airline', 'airport', 'city', 'country']),
        ]);
    }

    public function flightNotify(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'loader_id' => 'required|exists:loader_names,id',
            'operator_id' => 'required|exists:opertor_names,id',
            'car_id' => 'required|exists:cars,id',
            'image' => 'image|mimes:jpeg,png,jpg',
            'seal_number_one' => 'required|string',
            'seal_number_two' => 'required|string',
            'screening_date' => 'required|string',
            'screening_time' => 'required|string',
            'number_of_pieces' => 'required|integer',
        ]);

  

        $flight = Flight::with(['airline', 'airport', 'city', 'country'])
            ->findOrFail($request->flight_id);

        $employee = auth('employee')->user();

        $undertaking = Undertaking::create([
            'car_id' => $request->car_id,
            'flight_id' => $request->flight_id,
            'employee_id' => $employee->id,
            'image' => $request->image,
            'seal_number_one' => $request->seal_number_one,
            'seal_number_two' => $request->seal_number_two,
            'screening_date' => $request->screening_date,
            'screening_time' => $request->screening_time,
            'number_of_pieces' => $request->number_of_pieces,
            'loader_id' => $request->loader_id,
            'operator_id' => $request->operator_id
        ]);


        $setting = Setting::first();

        $responseData = [
            'status' => 'success',
            'message' => __('lang.Data saved successfully'),
            'flight' => $flight,
            'status_label' => $flight->status_label,
            // 'car_id' => $undertaking->car_id,
            'image' => $undertaking->image,
            'employee_id' => $employee->id,
            'company_name' => $setting->company_name ?? null,
            'manager_name' => $setting->manager_name ?? null,
            'seal_number_one' => $undertaking->seal_number_one,
            'seal_number_two' => $undertaking->seal_number_two,
            'screening_date' => $undertaking->screening_date,
            'screening_time' => $undertaking->screening_time,
            'number_of_pieces' => $undertaking->number_of_pieces,
            'car' => $undertaking->car,
            'loader' => $undertaking->loader,
            'operator' => $undertaking->operator

        ];
        // if ($imagePath) {
        //     $responseData['image'] =  asset('storage/' . $imagePath);
        // }


        return response()->json($responseData, 201);
    }


    // 1 to 2
    public function flightToStatustwo(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
        ]);

        $flight = Flight::with(['airline', 'airport', 'city', 'country'])->where('id', $request->flight_id)
            ->where('status', '1')
            ->first();

        // Check if flight is found
        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Flight with ID ' . $request->flight_id . ' not found or is not in status 3.',
            ], 404);
        }

        // $flight = Flight::with(['airline', 'airport', 'city', 'country'])
        //     ->where('status', '1')
        //     ->findOrFail($request->flight_id);


        $flight->status = '2';
        $flight->save();


        return response()->json([
            'status' => 'success',
            'message' => __('lang.Flight status updated successfully and Delivered to Airport employee'),
            'flight' => $flight,
            'status_label' => $flight->status_label,
        ], 200);
    }
    public function changeFlightStatusToFour(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'delivery_date' => 'required|',
            'delivery_time' => 'required|',
            'image' => '|image|mimes:jpeg,png,jpg',
        ]);

        // $flight = Flight::where('status', '3')->findOrFail($request->flight_id);
        $flight = Flight::where('id', $request->flight_id)
            ->where('status', '3')
            ->first();

        // Check if flight is found
        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Flight with ID ' . $request->flight_id . ' not found or is not in status 3.',
            ], 404);
        }

        $time = Time::create([
            'flight_id' => $flight->id,
            'delivery_date' => $request->delivery_date,
            'delivery_time' => $request->delivery_time,
            'image' => $request->image,
            'status' => '4',
        ]);
        // Update the flight status to 4
        $flight->status = '4';
        $flight->save();

        // Return a response
        return response()->json([
            'message' => __('lang.Flight status updated successfully and Luggage loaded'),
            'flight' => [
                'id' => $flight->id,
                'status' => $flight->status,
                'status_label' => $flight->status_label,
                'time' => $time,
                'image' => $time->image,
            ]
        ], 200);
    }

    public function getFlightsByAirline(Request $request)
    {

        $flights = Flight::where('airline_id', $request->input('airline_id'))
            ->with(['airport', 'country', 'city', 'airline'])
            ->orderBy('flight_date', 'asc')
            ->get();

        if (!$flights->count()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'No flights found for the provided airline .',
            ], 404);
        }

        // Return the list of flights
        return response()->json([
            'status' => 'success',
            'data' => $flights,
        ], 200);
    }


    // بالنسبه للموظف الاول
    public function isClosed(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
        ]);

        $flight = Flight::findOrFail($request->flight_id);

        $flight->is_closed = true;
        $flight->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Flight closed successfully for second employee',
            'flight' => $flight,
        ]);
    }


    public function isEmployeeRecieved(Request $request)
    {

        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'delivery_date' => 'required|',
            'delivery_time' => 'required|',
        ]);

        $flight = Flight::findOrFail($request->flight_id);

        $employeeId = auth('employee')->id();

        $time = Time::create([
            'flight_id' =>     $flight->id,
            'delivery_date' => $request->delivery_date,
            'delivery_time' => $request->delivery_time,
            'status' => '4',
        ]);

        // Update or create the EmployeeFlight record
        $employeeFlight = EmployeeFlight::updateOrCreate(
            [
                'flight_id' => $flight->id,
                'employee_id' => $employeeId,
            ],
            [
                'is_received' => true, // Set the is_received attribute to true
            ]
        );

        // Refresh the flight model to ensure appended attributes are recalculated
        // $flight->refresh();

        return response()->json([
            'status' => 'success',
            'message' => __('lang.Employee Received successfully'),
            'flight' => $flight, // This includes the updated is_employee_received attribute
            'is_received' => $flight->is_employee_received,
            'time' => $time, // Include the created Time record
        ]);
    }
}
