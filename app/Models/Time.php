<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Time extends Model
{
    use HasFactory , FileUpload;

    protected $fillable = [
        'flight_id',
        'delivery_date',
        'delivery_time',
        'image',
        'status',
    ];

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/times/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/times/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/times/' . $this->attributes['image']);
        } else {
            return asset('assets/media/avatars/blank.png');
        }
    }

    public static  function boot()
    {
        parent::boot();
        static::deleted(function ($model) {
            if (!empty($model->image)) {
                $file = explode('/', $model->image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/times/');
            }
        });
    }    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
}
