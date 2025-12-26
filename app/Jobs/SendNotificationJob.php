<?php

namespace App\Jobs;

use App\Http\Traits\FireBaseTrait;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, FireBaseTrait;


    protected  $employees;
    protected  $data;
    public function __construct($employees, $data)
    {
        $this->employees = $employees;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            foreach ($this->employees as $employee) {
                $notification = [];
                foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
                    $notification[$locale] = [
                        'title' => $this->data[$locale]['title'],
                        'body'  => $this->data[$locale]['body'],
                    ];
                }
                $notification['employee_id'] = $employee;
                $notification['notifiable_type'] = $this->data['notifiable_type'] ?? 'App\\Models\\Employee';
                $notification['notifiable_id'] = $this->data['notifiable_id'] ?? $employee;
                $notification['admin_notification_id'] = $this->data['id'] ?? null;
                $notification = Notification::create($notification);
                $employee = Employee::find($employee);
                if ($employee && $employee->fcm_token) {
                    $this->send((array)$employee->fcm_token, $notification);
                }
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
