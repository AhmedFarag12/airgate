<?php

namespace App\Http\Traits;

use App\Models\Employee;
use App\Jobs\SendNotificationJob;
use App\Models\AdminNotification;

trait NotificationTrait
{
    public function createNotification($request)
    {
        $notification = AdminNotification::create($request);
        $request['id'] = $notification->id;
        $this->sendNotification($request['employee_id'], $request);
    }
    public function sendNotification($employee_id, $notification)
    {
        if (in_array('all', $employee_id)) {
            Employee::where('status', '1')->chunkById(100, function ($employees) use ($notification) {
                $employeeIds = $employees->pluck('id')->toArray();
                SendNotificationJob::dispatch($employeeIds, $notification);
            });
        } else {
            Employee::where('status', '1')->whereIn('id', $employee_id)->chunkById(100, function ($employees) use ($notification) {
                $employeeIds = $employees->pluck('id')->toArray();
                SendNotificationJob::dispatch($employeeIds, $notification);
            });
        }
    }
}
