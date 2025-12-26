<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Setting extends Model
{

    use HasFactory, FileUpload, Translatable;

    protected $translatedAttributes = [
        'company_name',
        'manager_name',
    ];

    protected $fillable = [
        'company_name',
        'manager_name',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.company_name'] = 'required|string|min:3|max:255';
            $rules[$locale . '.manager_name'] = 'required|string|min:3|max:255';
        }
        // $rules['company_name'] = 'required|string|min:3|max:255';
        // $rules['manager_name'] = 'required|string|min:3|max:255';


        return $rules;
    }



}
