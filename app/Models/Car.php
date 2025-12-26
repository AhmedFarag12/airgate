<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'truck_number',
        'phone',
        'security_inspector_name',
        'driver_id',
        'truck_code',
        'type',
    ];

    public static function rules()
    {

        return [
            'name' => 'required|string',
            'truck_number' => 'required|string|unique:cars,truck_number|',
            'phone' => 'required|string|min:10|max:11',
            'security_inspector_name' => 'required|string',
            'truck_code' => 'required|string|unique:cars,truck_code',
            'driver_id' => 'required|unique:cars,driver_id',
            'type' => 'required|in:0,1',
        ];
    }

    protected $appends = [
        'car_type',

    ];

    public const CAR_TYPE = [
        0 => 'Hotel Car',
        1 => 'Airport Truck',
    ];


    public function getCarTypeAttribute()
    {
        return __('lang.' . self::CAR_TYPE[$this->attributes['type']]);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'car_id');
    }

    public function undertakings()
    {
        return $this->hasMany(Undertaking::class, 'car_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // public function flight()
    // {
    //     return $this->belongsTo(Flight::class);
    // }

    public function flights()
    {
        return $this->belongsToMany(Flight::class, 'vehicles')->withPivot('received', 'time', 'date', 'is_closed');
    }


    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class, 'car_id', 'id');
    }
}
