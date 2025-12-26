<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\SettingsRequest;
use Hamcrest\Core\Set;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:update settings')->only('edit', 'update');
    }
    public function edit()
    {
        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create([
                'company_name' => ' AirGate',
                'manager_name' => 'AirGate Manager',
            ]);
        }
        return view("AdminPanel.settings.edit", compact('settings'));
    }

    public function update(SettingsRequest $request)
    {
        $settings = Setting::first();
        $settings->update($request->validated());
        return redirect()->route("settings.edit")->with("success", __('lang.success'));
    }
}
