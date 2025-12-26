<?php

namespace App\Http\Traits;

use App\Models\Employee;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

trait FlightStatusTrait
{
    use NotificationTrait;
    /**
     * Automatically set the status to 1 if remaining is 0 before saving.
     */
    public function updateStatus($flight)
    {
        // Set the flight status to 1 and save it
        $flight->status = '1';
        $flight->save();

        // Prepare a localized notification message for each language
        $notification = [];
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $notification[$locale] = [
                'title' => trans('lang.new_notification1', [], $locale),
                'body' => trans('lang.new_notification_body1', [
                    'flight_number' => $flight->flight_number,
                ], $locale),
            ];
        }
        $notification['notifiable_type'] = 'App\\Models\\Flight';
        $notification['notifiable_id'] = $flight->id;
        // Find employees with job_title and status set to 1
        $employees = Employee::where('job_title', '1')->where('airport_id', $flight->airport_id)->where('status', '1')->pluck('id')->toArray();
        $this->sendNotification($employees, $notification);
    }



    public function notifyEmployee($flight)
    {

        $flight->status = '3';
        $flight->save();

        $notification = [];
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $notification[$locale] = [
                'title' => trans('lang.new_notification2', [], $locale),
                'body' => trans('lang.new_flight_notification_body2', [
                    'flight_number' => $flight->flight_number,
                ], $locale),
            ];
        }
        $notification['notifiable_type'] = 'App\\Models\\Flight';
        $notification['notifiable_id'] = $flight->id;
        $employees_job_2 = Employee::where('job_title', '2')->where('airport_id', $flight->airport_id)->where('airline_id',$flight->airline_id)->where('status', '1')->pluck('id')->toArray();

            $this->sendNotification($employees_job_2, $notification);

    }


}
