<?php

namespace App\Models;


use App\Models\AirLines;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class City extends Model
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['title'];

    protected $fillable = [
        'title',
        'country_id',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
        }
        // $rules['employee_id'] = 'required|array';
        $rules['country_id'] = 'required|exists:countries,id';

        return $rules;
    }



    public function country()
    {
        return $this->belongsTo(Country::class , 'country_id' ,'id');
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
