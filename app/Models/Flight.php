<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Flight extends Model
{
    use HasFactory ;

    protected $fillable = [
        'airport_id',
        'airline_id',
        'flight_number',
        'flight_date',
        'country_id',
        'city_id',
        'time',
        'passengers',
        'remaining',
        'status',
        'delivery_date',
        'delivery_time',
        'is_closed',

    ];
    protected $appends = [
        'status_label',
        'is_submitted',
        'passenger_count',
        'total_pieces',
        'total_weight',
        'employee_passenger_count',
        'employee_total_weight',
        'employee_total_pieces',
        'is_closed',
        'is_employee_received',

    ];

    protected $casts = [
        'employee_total_weight' =>  'double',
        'total_weight'=>'double',
    ];

    public static function rules()
    {

        $rules['airport_id'] = 'required|exists:airports,id';
        $rules['airline_id'] = 'required|exists:air_lines,id';
        $rules['country_id'] = 'required|exists:countries,id';
        $rules['city_id'] = 'required|exists:cities,id';
        $rules['flight_date'] = 'required|date|after_or_equal:today';
        $rules['time'] = 'required|';
        $rules['flight_number'] = ['required', 'string', 'max:10', Rule::unique('flights')->ignore(request()->id)->where('flight_date', request()->flight_date)];
        // $rules['flight_number'] = 'required|string|max:10';
        $rules['passengers'] = 'required|integer|min:1';


        return $rules;
    }

    public function getStatusLabelAttribute()
    {
        $statusLabels = [
            0 =>  __('lang.pending') ,
            1 =>  __('lang.In the car'),
            2 =>  __('lang.Delivered to airport employee'),
            3 =>  __('lang.Inspected and delivered to airline employee'),
            4 =>  __('lang.Luggage loaded'),
        ];

        return $statusLabels[$this->status] ?? 'Unknown';  // Default
    }
    public function getPassengerCountAttribute()
    {
        return $this->passengerData()->count();
    }

    public function getTotalPiecesAttribute()
   {
      return $this->passengerData()->sum('number_of_pieces');
   }

   public function getTotalWeightAttribute()
{
    return (double) $this->passengerData()->sum('total_weight');
}

    public function getIsSubmittedAttribute(){

        if(Auth::guard('employee')->check()){
            return EmployeeFlight::where('flight_id',$this->id)
            ->where('employee_id',auth('employee')->id())
             ->where('is_completed','1')
            ->exists();
        }
        return false;
    }
    public function getEmployeePassengerCountAttribute()
{
    if (auth('employee')->check()) {
        $employeeId = auth('employee')->id();
        return $this->passengerData()
            ->whereHas('employeeFlight', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->count();
    }

    return 0; // Default to 0 if no authenticated employee
}
    public function getEmployeeTotalWeightAttribute()
{
    if (Auth::guard('employee')->check()) {
        $employeeId = Auth::guard('employee')->id();
        return (double) $this->passengerData()
            ->whereHas('employeeFlight', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
         ->sum('total_weight');

    }

    return 0.0; // Default to 0.0 if no authenticated employee
}

public function getEmployeeTotalPiecesAttribute()
{
    if (Auth::guard('employee')->check()) {
        $employeeId = Auth::guard('employee')->id();
        return $this->passengerData()
            ->whereHas('employeeFlight', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->sum('number_of_pieces');
    }

    return 0; // Default to 0 if no authenticated employee
}
public function getIsEmployeeReceivedAttribute()
{
    if(Auth::guard('employee')->check()){
        $employeeId = auth('employee')->id();
        return EmployeeFlight::where('flight_id', $this->id)
            ->where('employee_id', $employeeId)
            ->where('is_received', true) // Check the status
            ->exists();
    }
    return false;
}

public function getIsClosedAttribute()
{
    return (bool) $this->attributes['is_closed'];
}

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }

    public function airline()
    {
        return $this->belongsTo(AirLines::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_flight');
    }

    public function passengers()
    {
        return $this->hasManyThrough(Passenger::class, EmployeeFlight::class);
    }
    public function passengerData()
    {
        return $this->hasManyThrough(
            Passenger::class,     // Final Model
            EmployeeFlight::class, // Intermediate Model
            'flight_id',           // Foreign Key on EmployeeFlight (to flights table)
            'employee_flight_id',  // Foreign Key on Passenger (to employee_flight table)
            'id',                  // Local Key on Flights (primary key)
            'id'                   // Local Key on EmployeeFlight (primary key)
        );
    }

    public function employeeFlights()
{
    return $this->hasMany(EmployeeFlight::class, 'flight_id', 'id');
}

public function vehicles()
{
    return $this->hasMany(Vehicle::class, 'flight_id', 'id');

}

public function undertakings()
{
    return $this->hasMany(Undertaking::class, 'flight_id');
}

public function cars()
{
    return $this->belongsToMany(Car::class,'vehicles')->withPivot('received','time','date','is_closed');
}
public function times()
{
    return $this->hasMany(Time::class);
}


}
