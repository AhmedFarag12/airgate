<?php

namespace App\Http\Controllers\API;

use App\Models\Flight;
use App\Models\Luggage;
use App\Models\Vehicle;
use App\Models\Passenger;
use Illuminate\Http\Request;
use App\Models\EmployeeFlight;
use App\Http\Controllers\Controller;
use App\Http\Traits\FlightStatusTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;


class PassengerController extends Controller
{
    use FlightStatusTrait;

    /**
     * Store a new passenger and associated luggage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'number_of_pieces' => 'required|numeric',
            'passport_id' => 'required|unique:passengers,passport_id|min:4',
            'luggage' => 'array',
            'luggage.*.tag' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    // تحقق من تكرار tag لنفس الراكب داخل نفس الطلب
                    $tagsInRequest = collect($request->luggage)->pluck('tag');
                    if ($tagsInRequest->countBy()->get($value) > 1) {
                        $fail(__('The tag :value is duplicated for the same passenger.', ['value' => $value]));
                    }
                }
            ],
            'luggage.*.total_weight' => 'required|numeric',
            'flight_id' => 'required|exists:flights,id',
            'car_id' => 'required|exists:cars,id',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.data_already_exists'),
            ], 422);
        }

        $flight = Flight::findOrFail($request->flight_id);
        $luggageWeight = 0;

        // Check if there are enough seats available
        if ($flight->remaining < 1) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.Not enough seats available on this flight')
            ], 422);
        }

        // Calculate total luggage weight
        foreach ($request->luggage ?? [] as $luggageInfo) {
            $luggageWeight += $luggageInfo['total_weight'];
        }

        // Get the authenticated employee
        $employee = auth('employee')->user();

        $employeeFlight = EmployeeFlight::updateOrCreate([
            'employee_id' => $employee->id,
            'flight_id' => $request->flight_id,
        ], [
            'employee_id' => $employee->id,
            'flight_id' => $request->flight_id,
        ]);
        $vehicle = Vehicle::where('car_id', $request->car_id)
            ->where('flight_id', $request->flight_id)
            ->first();

        if (!$vehicle) {
            // إذا لم تكن مرتبطة، قم بإنشاء سجل جديد في جدول vehicles
            $vehicle = Vehicle::create([
                'car_id' => $request->car_id,
                'flight_id' => $request->flight_id,
                'employee_flight_id' => $employeeFlight->id,
                'received' => false,
                'time' => NULL,
                'date' => Null,
                'is_closed' => false,
            ]);
        }
        // Create the passenger record
        $passenger = Passenger::create([
            'number_of_pieces' => $request->number_of_pieces,
            'passport_id' => $request->passport_id,
            'total_weight' => $luggageWeight,
            'employee_flight_id' => $employeeFlight->id,
            'car_id' => $request->car_id,
        ]);

        // Decrease the available seats
        $flight->remaining -= 1;
        $flight->save();

        // Create luggage records
        $luggageList = [];
        foreach ($request->luggage ?? [] as $luggageInfo) {
            $luggage = Luggage::create([
                'tag' => $luggageInfo['tag'],
                'total_weight' => $luggageInfo['total_weight'],
                'passenger_id' => $passenger->id,
            ]);
            $luggageList[] = [
                'tag' => $luggage->tag,
                'total_weight' => $luggage->total_weight,
            ];
        }

        // Calculate totals for passengers associated with the specific car
        $employeeIds = EmployeeFlight::where('flight_id', $request->flight_id)->pluck('id')->toArray();
        $carPassengers = Passenger::whereIn('employee_flight_id', $employeeIds)->where('car_id', $request->car_id)->get();
        $totalPassengers = $carPassengers->count();
        $totalWeight = $carPassengers->sum('total_weight');
        $totalPieces = $carPassengers->sum('number_of_pieces');


        // Return response
        return response()->json([
            'status' => 'success',
            'message' => __('lang.Passenger created successfully'),
            'passenger' => [
                'id' => $passenger->id,
                'number_of_pieces' => $passenger->number_of_pieces,
                'passport_id' => $passenger->passport_id,
                'total_weight' => $passenger->total_weight,
                'luggage' => $luggageList,
            ],
            'flight' => [
                'flight_id' => $flight->id,
                'remaining' => $flight->remaining,
                'passengers' => $flight->passengers,
                'employee_passenger_count' => $flight->employee_passenger_count,
                'employee_total_weight' => $flight->employee_total_weight,
                'employee_total_pieces' => $flight->employee_total_pieces,
            ],
            'car' => [
                'car' => $passenger->car,
            ],
            'totals' => [
                'total_passengers' => $totalPassengers,
                'total_weight' => $totalWeight,
                'total_pieces' => $totalPieces,
            ],

        ]);
    }


    public function show($id)
    {
        $passenger = Passenger::with(['luggage', 'employeeFlight.flight'])->find($id);

        if (!$passenger) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Passenger not found',
            ]);
        }
        $response = [
            'flight_id' => $passenger->employeeFlight->flight->id,
            'passenger' => [
                // 'name' => $passenger->name,
                // 'phone' => $passenger->phone,
                'total_weight' => $passenger->total_weight,
                'number_of_pieces' => $passenger->number_of_pieces,
                'passport_id' => $passenger->passport_id,
                'luggage' => $passenger->luggage->map(function ($luggage) {
                    return [
                        'tag' => $luggage->tag,
                        'total_weight' => $luggage->total_weight,
                    ];
                }),
                'car' => $passenger->car,
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $response,
        ]);
    }

    public function update(Request $request, $id)
    {
        $passenger = Passenger::find($id);

        if (!$passenger) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Passenger not found',
            ]);
        }

        // Validate the request
        $validator = Validator::make($request->all(), [
            'passport_id' => 'string|unique:passengers,passport_id,' . $id,
            'luggage' => 'array|min:1',
            'luggage.*.tag' => ['', Rule::unique('luggages')->where(function ($query) use ($passenger) {
                return $query->where('passenger_id', '!=', $passenger->id);
            })],
            'luggage.*.total_weight' => 'numeric',
            'number_of_pieces' => 'numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors(),
            ], 422);
        }

        // Update passenger's details
        $passenger->update([
            'passport_id' => $request->passport_id ?? $passenger->passport_id,
            'total_weight' => $request->total_weight ?? $passenger->total_weight,
            'number_of_pieces' => $request->number_of_pieces ?? $passenger->number_of_pieces,
        ]);

        // Handling luggage update
        // Delete luggage that is no longer in the request
        $currentLuggageTags = collect($request->luggage)->pluck('tag')->toArray();
        $passenger->luggage()->whereNotIn('tag', $currentLuggageTags)->delete();

        $luggageList = [];
        foreach ($request->luggage as $luggageData) {
            // Update or create luggage record based on tag and passenger_id
            $luggage = $passenger->luggage()->updateOrCreate(
                [
                    'tag' => $luggageData['tag'], // Ensure unique tag for the passenger
                ],
                [
                    'total_weight' => $luggageData['total_weight'], // Update the weight of the luggage
                    'passenger_id' => $passenger->id, // Associate luggage with the correct passenger
                ]
            );

            $luggageList[] = [
                'id' => $luggage->id,
                'tag' => $luggage->tag,
                'total_weight' => $luggage->total_weight,
            ];
        }

        // Return response with updated passenger and luggage data
        return response()->json([
            'message' => __('lang.Passenger updated successfully'),
            'passenger' => [
                'id' => $passenger->id,
                'passport_id' => $passenger->passport_id,
                'luggage' => $luggageList,
                'number_of_pieces' => $passenger->number_of_pieces,
                'car_id' => $passenger->car_id,
            ],
        ]);
    }
    public function SearchPassenger(Request $request, $flightId)
    {
        $currentPage = $request->query('current_page', 1); // Get 'current_page' from query params in the URL
        $perPage = 15;

        $passportId = $request->query('passport_id');

        $flight = Flight::with(['employeeFlights.passengers.luggage'])->find($flightId);

        if (!$flight) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Flight not found',
            ]);
        }

        $passengers = $flight->employeeFlights->flatMap(function ($employeeFlight) {
            return $employeeFlight->passengers->map(function ($passenger) {
                return [
                    'id' => $passenger->id,
                    'passport_id' => $passenger->passport_id,
                    'number_of_pieces' => $passenger->number_of_pieces,
                    'total_weight' => $passenger->total_weight,
                    'luggage' => $passenger->luggage->map(function ($luggage) {
                        return [
                            'tag' => $luggage->tag,
                            'total_weight' => $luggage->total_weight,
                        ];
                    }),
                ];
            });
        });

        if ($passportId) {
            $passengers = $passengers->filter(function ($passenger) use ($passportId) {
                return $passenger['passport_id'] === $passportId;
            });
        }

        $totalPassengers = $passengers->count();
        $totalPages = ceil($totalPassengers / $perPage);

        $currentPagePassengers = $passengers->forPage($currentPage, $perPage)->values()->toArray();

        return response()->json([
            'flight_id' => $flight->id,
            'flight_number' => $flight->flight_number,
            'flight_date' => $flight->flight_date,
            'time' => $flight->time,
            'airline' => $flight->airline->title,
            'airport' => $flight->airport->title,
            'city' => $flight->city->title,
            'country' => $flight->country->title,
            'remaining' => $flight->remaining,
            'status' => $flight->status_label,
            'current_page' => $currentPage,
            'total_pages' => $totalPages,
            'total_passengers' => $totalPassengers,
            'passengers' => $currentPagePassengers,
        ]);
    }


    public function storeVehicles(Request $request)
    {
        $employee = auth('employee')->user(); // الحصول على الموظف الحالي

        $validator = Validator::make($request->all(), [
            'car_id' => [
                'required',
                'exists:cars,id',
                // السماح لنفس الموظف فقط بإعادة استخدام السيارة، ومنع غيره من استخدامها
                \Illuminate\Validation\Rule::unique('vehicles')->where(function ($query) use ($request, $employee) {
                    return $query->where('flight_id', $request->flight_id)
                        ->whereNotExists(function ($subQuery) use ($employee, $request) {
                            $subQuery->select('id')
                                ->from('vehicles')
                                ->whereColumn('vehicles.car_id', 'vehicles.car_id') // ✅ تصحيح الخطأ هنا
                                ->where('vehicles.flight_id', $request->flight_id)
                                ->where('vehicles.employee_flight_id', function ($subQuery2) use ($employee, $request) {
                                    $subQuery2->select('id')
                                        ->from('employee_flight')
                                        ->where('employee_id', $employee->id)
                                        ->where('flight_id', $request->flight_id)
                                        ->limit(1);
                                });
                        });
                }),
            ],
            'image' => 'image|mimes:jpeg,png,jpg|',
            'flight_id' => 'required|exists:flights,id',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }



        $flight = Flight::findOrFail($request->flight_id)->load('country', 'city', 'airport', 'airline');

        // ربط الموظف بالرحلة
        $employeeFlight = EmployeeFlight::firstOrCreate([
            'employee_id' => $employee->id,
            'flight_id' => $request->flight_id,
        ]);

        if (!$employeeFlight) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.No matching employee flight found for the given car'),
            ], 422);
        }

        // Check if the car is already assigned to another flight
        $existingVehicle = Vehicle::where('car_id', $request->car_id)->where('is_closed', true)->first();
        // السماح للموظف بتحديث بيانات السيارة الخاصة به بدلاً من إنشاء سجل جديد
        $vehicle = Vehicle::updateOrCreate([
            'car_id' => $request->car_id,
            'flight_id' => $request->flight_id,
            'employee_flight_id' => $employeeFlight->id,
        ], [
            'image' => $request->image,
            // 'date' => $request->date,
            // 'time' => $request->time,
        ]);



        // بيانات الاستجابة
        $responseData = [
            'status' => 'success',
            'message' => __('lang.Car stored successfully'),
            'data' => [
                'car_id' => $vehicle->car_id,
                'image' => $vehicle->image,
                'employee_flight_id' => $vehicle->employee_flight_id,
                'flight' => $flight,
                'car' => $vehicle->car,
                // 'date' => $vehicle->date,
                // 'time' => $vehicle->time,
            ],
        ];


        return response()->json($responseData, 201);
    }



    public function getPaginatedPassengers(Request $request)
    {
        $request->validate([
            'current_page' => 'required|integer|min:1',
            'per_page' => 'required|integer|min:1|max:100',
        ]);

        $currentPage = $request->current_page;
        $perPage = $request->per_page;

        $passengers = Passenger::paginate($perPage, ['*'], 'page', $currentPage);

        $response = [
            'current_page' => $passengers->currentPage(),
            'total_pages' => $passengers->lastPage(),
            'per_page' => $passengers->perPage(),
            'total_passengers' => $passengers->total(),
            'passengers' => $passengers->items(),
        ];

        return response()->json($response);
    }

    public function PaginatePassengers(Request $request, $flightId)
    {
        $perPage = 15;

        $passportId = $request->query('passport_id');

        $flight = Flight::findOrFail($flightId);
        $passengers = $flight->passengers()->when($request->has('passport_id'), function ($query) use ($request) {
            $query->where('passport_id', $request->passport_id);
        })->paginate($perPage);

        return response()->json([
            "status" => "success",
            "data" => $passengers
        ], 200);
    }
}
