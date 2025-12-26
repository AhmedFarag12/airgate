<?php


use App\Models\Vehicle;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\AuthController;
use App\Http\Controllers\AdminPanel\CarsController;
use App\Http\Controllers\AdminPanel\PageController;
use App\Http\Controllers\AdminPanel\RoleController;
use App\Http\Controllers\AdminPanel\AdminController;
use App\Http\Controllers\AdminPanel\CitiesController;
use App\Http\Controllers\AdminPanel\FlightsController;
use App\Http\Controllers\AdminPanel\AirLinesController;
use App\Http\Controllers\AdminPanel\AirportsController;
use App\Http\Controllers\AdminPanel\SettingsController;
use App\Http\Controllers\AdminPanel\VehiclesController;

use App\Http\Controllers\AdminPanel\CountriesController;
use App\Http\Controllers\AdminPanel\DashboardController;
use App\Http\Controllers\AdminPanel\EmployeesController;
use App\Http\Controllers\AdminPanel\LoadersController;
use App\Http\Controllers\AdminPanel\MessagesController;
use App\Http\Controllers\AdminPanel\PassengerController;
use App\Http\Controllers\AdminPanel\PassengersController;
use App\Http\Controllers\AdminPanel\NotificationController;
use App\Http\Controllers\AdminPanel\OperatorsController;
use App\Http\Controllers\AdminPanel\UndertakingsController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(
    [
        'prefix'     => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::middleware(['guest'])->group(function () {
            Route::get('/', [AuthController::class, 'login'])->name('auth.login');
            Route::post('/login', [AuthController::class, 'postLogin'])->name('post.login');
        });

        Route::middleware('auth:web')->group(function () {

            Route::get('/dashboard', DashboardController::class)->name('dashboard');

            Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

            Route::middleware('isSuperAdmin')->group(function () {

                Route::get('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('admins.destroy');
                Route::resource('admins', AdminController::class)->except('destroy');
                Route::get('/role/delete/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
                Route::resource('role', RoleController::class)->except('destroy');

            });
            Route::resource('pages', PageController::class)->except(['destroy', 'show', 'create', 'store']);
            Route::get('/notification/delete/{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
            Route::resource('notification', NotificationController::class)->except(['show', 'edit', 'update', 'destroy']);
            Route::get('/airlines/delete/{airline}', [AirLinesController::class, 'destroy'])->name('airlines.destroy');
            Route::get('/countries/delete/{country}', [CountriesController::class, 'destroy'])->name('countries.destroy');
            Route::get('/cities/delete/{city}', [CitiesController::class, 'destroy'])->name('cities.destroy');
            Route::get('/airports/delete/{airport}', [AirportsController::class, 'destroy'])->name('airports.destroy');
            Route::get('/flights/delete/{flight}', [FlightsController::class, 'destroy'])->name('flights.destroy');
            Route::get('/cars/delete/{car}', [CarsController::class, 'destroy'])->name('cars.destroy');
            Route::get('/loaders/delete/{loader}', [LoadersController::class, 'destroy'])->name('loaders.destroy');
            Route::get('/operators/delete/{operator}', [OperatorsController::class, 'destroy'])->name('operators.destroy');

            Route::resource('airlines', AirLinesController::class)->except(['destroy']);
            Route::resource('countries', CountriesController::class)->except(['destroy']);
            Route::resource('cities', CitiesController::class)->except(['destroy']);
            Route::resource('employees', EmployeesController::class);
            Route::resource('airports', AirportsController::class)->except(['destroy']);
            Route::resource('flights', FlightsController::class)->except(['destroy']);
            Route::resource('cars', CarsController::class)->except(['destroy']);
            Route::resource('operators', OperatorsController::class)->except(['destroy']);
            Route::resource('loaders', LoadersController::class)->except(['destroy']);



            Route::get('/settings/edit', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings/update', [SettingsController::class, 'update'])->name('settings.update');

            Route::resource('messages', MessagesController::class);
            Route::delete('/messages/{id}', [MessagesController::class, 'destroy'])->name('messages.destroy');

            Route::resource('undertakings', UndertakingsController::class);
            Route::delete('/undertakings/{id}', [UndertakingsController::class, 'destroy'])->name('undertakings.destroy');
            Route::get('/undertakings/get-cars-by-flight', [UndertakingsController::class, 'getCarsByFlight']);

            Route::put('/messages/{id}/update-seen', [MessagesController::class, 'updateSeen'])->name('messages.update-seen');

            Route::get('/flights/{flight}/passengers', [FlightsController::class, 'showPassengers'])->name('flights.passengers');
            Route::get('/flights/preview/{flight_number}', [FlightsController::class, 'previewFlightByFlightNumber'])->name('flights.preview');


            Route::get('undertakings/car/{carId}/flight/{flightId}/pdf', [UndertakingsController::class, 'downloadCarPdf'])->name('undertakings.car.pdf');

            Route::get('/cars/{car}/data', [CarsController::class, 'showData'])->name('cars.data');

        });
    }

);
