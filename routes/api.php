<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CarsController;
use App\Http\Controllers\API\PageController;
use App\Http\Controllers\API\FlightsController;
use App\Http\Controllers\API\AirlinesController;
use App\Http\Controllers\API\AirportsController;
use App\Http\Controllers\API\MessagesController;
use App\Http\Controllers\API\PasswordController;
use App\Http\Controllers\API\SettingsController;
use App\Http\Controllers\API\CountriesController;
use App\Http\Controllers\API\PassengerController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\EmployeeFlightController;
use App\Http\Controllers\API\LoadersController;
use App\Http\Controllers\API\OperatorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::post('forget/password', [PasswordController::class, 'forgetPassword']);
Route::post('confirm/otp', [PasswordController::class, 'confirmOTP']);
Route::get('/countries', [CountriesController::class, 'index']);
Route::get('/cities/{id}', [CountriesController::class, 'show']);
Route::get('/airlines', [AirlinesController::class, 'index']);
Route::get('/airlines/{id}', [AirlinesController::class, 'show']);
Route::get('/airports', [AirportsController::class, 'index']);
Route::get('/airports/{id}', [AirportsController::class, 'show']);

// Route::get('/undertaking-data' , [SettingsController::class,  'index']);


Route::group(['middleware' => ['auth:employee', 'isActive:employee',]], function () {
    Route::get('profile', [AuthController::class, 'profile']);
    Route::get('logout', [AuthController::class, 'logout']);
    Route::post('fcm-token', [AuthController::class, 'updateFCMToken']);
    Route::post('update/profile', [AuthController::class, 'updateProfile']);
    Route::post('reset/password', [PasswordController::class, 'resetPassword']);
    Route::post('change/password', [PasswordController::class, 'changePassword']);
    Route::get('notification/', [NotificationController::class, 'showAll']);
    Route::get('notification/{id}', [NotificationController::class, 'showNotification']);
    Route::get('notification/mark/read', [NotificationController::class, 'markAllRead']);
    Route::get('notification/delete/{id}', [NotificationController::class, 'deleteNotification']);
    Route::get('page/{page}', PageController::class);
    Route::post('/flights/search', [FlightsController::class, 'searchFlight']);
    Route::get('/passengers', [PassengerController::class, 'index']);



    Route::get('/flights', [FlightsController::class, 'index']);
    Route::get('/flights/{id}', [FlightsController::class, 'show']);
    Route::post('/flights/get-by-airline', [FlightsController::class, 'getFlightsByAirline']);
    Route::get('/passengers/{id}', [PassengerController::class, 'show']);
    Route::put('/passengers/{id}', [PassengerController::class, 'update']);
    Route::get('/flights/{flightId}/vehicles', [PassengerController::class, 'showVehicles']);
    Route::get('/flights/{flightId}/passengers', [PassengerController::class, 'SearchPassenger']);
    Route::get('/flights/{flightId}/passengers/paginated', [PassengerController::class, 'PaginatePassengers']);
    Route::get('/cars/by-type', [CarsController::class, 'getCarsByType']);
    Route::post('messages', [MessagesController::class, 'store']);

    Route::get('/cars/flight/{flightId}', [CarsController::class, 'getCarsByFlight']);
    Route::get('/loaders', [LoadersController::class, 'index']);
    Route::get('/operators', [OperatorController::class, 'index']);

    Route::post('/isreceived', [FlightsController::class, 'isEmployeeRecieved']);

    Route::group(['middleware' => 'JobTitle:0'], function () {
        Route::post('/passengers', [PassengerController::class, 'store']);
        Route::post('/vehicles/close', [CarsController::class, 'checkCarClosed']);
        Route::post('/vehicles/store', [PassengerController::class, 'storeVehicles']);
        Route::post('/flights/supervisor-update-status', [FlightsController::class, 'supervisorUpdateStatus']);
        Route::post('/flight/update-completion', [FlightsController::class, 'updateFlightCompletion']);
    });

    Route::group(['middleware' => 'JobTitle:1'], function () {
        Route::post('/flights/status/notify', [FlightsController::class, 'changeFlightStatus']);
        Route::post('/flights/status', [FlightsController::class, 'flightNotify']);
        Route::post('/flights/statusToTwo', [FlightsController::class, 'flightToStatustwo']);
        Route::post('/flights/close', [FlightsController::class, 'isClosed']);
        Route::post('/car/received', [CarsController::class, 'receivedCar']);
    });

    Route::group(['middleware' => 'JobTitle:2'], function () {
        Route::post('/flights/status/update-to-four', [FlightsController::class, 'changeFlightStatusToFour']);
    });
});
