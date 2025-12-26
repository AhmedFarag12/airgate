<?php

namespace App\Models;

use App\Models\EmployeeFlight;
use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Vehicle extends Model
{
    use HasFactory, FileUpload;

    protected $fillable = [
        'car_id',
        'employee_flight_id',
        'flight_id',
        'image',
        'received',
        'time',
        'date',
        'is_closed',
    ];

    protected $appends = [
        'is_received', 
    ];
    public $casts = [
        'car_id' => 'integer',
        'employee_flight_id' => 'integer',
        'flight_id' => 'integer',
    ];

    public function setImageAttribute($value)
    {
        // Check if the value is an uploaded file
        if ($value && $value instanceof \Illuminate\Http\UploadedFile) {
            $filename = time() . '.' . $value->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($value, $filename, 'uploads/vehicles/');
        } else {
            // If it's a string (e.g., editing without re-uploading image)
            $this->attributes['image'] = $value;
        }
    }

    public function getImageAttribute()
    {
        return $this->attributes['image'] ? asset('uploads/vehicles/' . $this->attributes['image']) : asset('assets/media/avatars/blank.png');
    }


    public function getIsReceivedAttribute()
    {
        // Return true if 'received' is true, otherwise return false
        return $this->attributes['received'] ?? false;
    }
    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id', 'id');
    }

    public function employeeFlight()
    {
        return $this->belongsTo(EmployeeFlight::class, 'employee_flight_id', 'id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id', 'id');
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }
}
