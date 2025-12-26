<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Luggage extends Model
{
    use HasFactory;

    protected $fillable = [
        'passenger_id',
        'tag',
        'total_weight',
    ];

    protected $casts = [
        'total_weight' => 'double',
    ];


    protected $table = 'luggages';



    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }
}
