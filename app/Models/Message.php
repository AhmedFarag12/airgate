<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $fillable = ['message', 'seen', 'employee_id', 'flight_id'];


    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
