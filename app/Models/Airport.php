<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class Airport extends Model
{
    use HasFactory, Translatable, FileUpload;
    public $translatedAttributes = ['title'];

    protected $fillable = [
        'title',
        'image',
    ];


    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
        }

        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        // $rules['employee_id'] = 'required|array';
        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/airports/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/airports/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/airports/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/airports/');
            }
        });
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function flights()
    {
        return $this->hasMany(Flight::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}


