<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeFlight extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $table = 'employee_flight';


    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'employee_flight_id', 'id');
    }
}
