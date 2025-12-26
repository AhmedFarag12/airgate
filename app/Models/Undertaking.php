<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\FileUpload;


class Undertaking extends Model
{
    use HasFactory, FileUpload;

    protected $fillable = [
        'car_id',
        'flight_id',
        'employee_id',
        'baybill',
        'image',
        'loader_id',
        'operator_id',
        'seal_number_one',
        'seal_number_two',
        'screening_date',
        'screening_time',
        'number_of_pieces',
    ];

    public function setImageAttribute($value)
    {
        // Check if the value is an uploaded file
        if ($value && $value instanceof \Illuminate\Http\UploadedFile) {
            $filename = time() . '.' . $value->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($value, $filename, 'uploads/undertakings/');
        } else {
            // If it's a string (e.g., editing without re-uploading image)
            $this->attributes['image'] = $value;
        }
    }

    public function getImageAttribute()
    {
        return $this->attributes['image'] ? asset('uploads/undertakings/' . $this->attributes['image']) : asset('assets/media/avatars/blank.png');
    }


    public function getIsReceivedAttribute()
    {
        // Return true if 'received' is true, otherwise return false
        return $this->attributes['received'] ?? false;
    }


    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function loader()
    {
        return $this->belongsTo(LoaderName::class);
    }

    public function operator()
    {
        return $this->belongsTo(OpertorName::class);
    }
}
