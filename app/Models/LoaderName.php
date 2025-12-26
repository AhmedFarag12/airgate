<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class LoaderName extends Model
{
    use HasFactory;

    protected $fillable =   [
        'loader_name'
    ];

    public static function rules()
    {
            $rules['loader_name'] = 'required|string';

        return $rules;
    }

    public function undertakings()
    {
        return $this->hasMany(Undertaking::class);
    }
}
