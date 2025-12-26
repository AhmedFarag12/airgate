<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\User;
use App\Models\Luggage;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AirLines;
use App\Models\Airport;
use App\Models\Car;
use App\Models\City;
use App\Models\Country;
use App\Models\Flight;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $active_Employees = Employee::where('status', '1')->count();
        $inactive_Employees = Employee::where('status', '0')->count();
        $Employees = Employee::count();
        $cars = Car::count();
        $airlines = AirLines::count();
        $airports = Airport::count();
        $flights = Flight::count();
        $cities = City::count();
        $countries = Country::count();
        $users = User::count();
        return view('welcome', get_defined_vars());
    }
}
