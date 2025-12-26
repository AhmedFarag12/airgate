<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class OpertorName extends Model
{
    use HasFactory;

    protected $fillable =   [
        'opertor_name'
    ];

    public static function rules()
    {
            $rules['opertor_name'] = 'required|string';

        return $rules;
    }

    public function undertakings()
    {
        return $this->hasMany(Undertaking::class);
    }

}
