<?php

namespace App\Models;

use App\Models\Flight;
use App\Models\Airport;
use App\Http\Traits\FileUpload;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable implements JWTSubject

{
    use HasFactory, FileUpload;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'job_title',
        'is_supervisor',
        'password',
        'image',
        'status',
        'fcm_token',
        'airline_id',
        'airport_id',
    ];

    public static $rules = [
        'name' => 'required|string',
        'email' => 'required|email|unique:employees,email,',
        'password' => 'required|string|min:8',
        'confirm-password' => 'required_if:password,!=,blank|same:password',
        'phone' => 'required|string|min:10|max:11|unique:employees,phone,',
        'job_title' => 'required|string|in:0,1,2',
        // 'is_supervisor' => 'boolean',
        'image' => 'image|mimes:png,jpg,jpeg|',
        'status' => 'required|in:0,1',
        // 'airport_id' => 'required_if:job_title,1|required_if:job_title,2|prohibited_if:job_title,0|nullable|exists:airports,id',
        // 'airline_id' => 'required_if:job_title,2|prohibited_if:job_title,0|prohibited_if:job_title,1|nullable|exists:air_lines,id',
        'airport_id' => 'required_if:job_title,1|required_if:job_title,2|nullable|exists:airports,id',
        'airline_id' => 'required_if:job_title,2|nullable|exists:air_lines,id',
    ];



    protected $appends = [
        'status_string',
        'job_title_text',
    ];

    protected $hidden = [
        'password',
    ];


    public const JOB_TITLES = [
        0 => 'Hotel Employee',
        1 => 'Airport Employee',
        2 => 'Airline Employee',
    ];



    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function setImageAttribute($value)
    {
        $filename = time() . '.' . $value->getClientOriginalExtension();
        $this->attributes['image'] = $this->uploadImage($value, $filename, 'uploads/employees/');
    }

    public function getImageAttribute()
    {
        return $this->attributes['image'] ? asset('uploads/employees/' . $this->attributes['image']) : asset('assets/media/avatars/blank.png');
    }

    public function getStatusStringAttribute()
    {
        return $this->status == 1 ? __('lang.active') : __('lang.inactive');
    }

    public function otps()
    {
        return $this->hasMany(Otp::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function getJobTitleTextAttribute()
    {
        return __('lang.' . self::JOB_TITLES[$this->attributes['job_title']]);
    }

    public function airline()
    {
        return $this->belongsTo(AirLines::class);
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }

    public function flights()
    {
        return $this->belongsToMany(Flight::class, 'employee_flight');
    }
    public function undertakings()
    {
        return $this->hasMany(Undertaking::class, 'employee_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
