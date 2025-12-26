<?php

namespace App\Models;

use App\Models\City;
use App\Models\AirLines;
use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class Country extends Model
{

    use HasFactory, Translatable,FileUpload;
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
                $this->removeImage($this->attributes['image'], 'uploads/countries/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/countries/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/countries/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/countries/');
            }


        });
    }

    public function cities()
    {
        return $this->hasMany(City::class , 'country_id' , 'id');
    }
    public function flights()
    {
        return $this->hasMany(Flight::class);
    }

    public function airlines()
    {
        return $this->hasMany(AirLines::class);
    }

    public function airport()
    {
        return $this->hasMany(Airport::class);
    }




}
