<?php

namespace App\Models;

use App\Models\Luggage;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class Passenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'total_weight',
        'number_of_pieces',
        'passport_id',
        'employee_flight_id',
        'car_id',
    ];

    protected $casts = [
        'number_of_pieces' => 'integer',
        'total_weight' => 'double',
    ];

    public function luggage()
    {
        return $this->hasMany(Luggage::class);
    }

    public function employeeFlight()
    {
        return $this->belongsTo(EmployeeFlight::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

}
