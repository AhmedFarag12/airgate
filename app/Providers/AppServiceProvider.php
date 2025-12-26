<?php

namespace App\Providers;

use App\Models\Employee;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['AdminPanel.layouts.menu'], function ($view) {
            $employee_count = Employee::where('status', '0')->count();
            $data['employee_count'] = $employee_count;
            $view->with('data', $data);
        });
    }
}
