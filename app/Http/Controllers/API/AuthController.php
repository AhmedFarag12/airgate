<?php

namespace App\Http\Controllers\API;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\registerEmployee;
use App\Http\Requests\API\UpdateProfileRequest;
use App\Models\AirLines;

class AuthController extends Controller
{
    public function login(Request $request)
    {

        $credentials = [
            'password' => $request->input('password'),
            'email' => $request->input('email'),
        ];

        if (!$token = auth('employee')->attempt($credentials)) {
            return response()->json([
                'status' => 'failed',
                'message' => __('auth.failed'),
            ], 422);
        } else if (auth('employee')->user()->status == '0') {

            return response()->json([
                'status' => 'failed',
                'message' => __('lang.inactive'),
            ], 422);
        } else {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => auth('employee')->user(),
                    'token' => $token
                ],
            ], 200);
        }
    }

    public function profile()
    {

        return response()->json([
            'status' => 'success',
            'data' =>  auth('employee')->user()->load('airport', 'airLine'),
        ], 200);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        // auth('employee')->user()->update($request->validated());

        // return response()->json([
        //     'status' => 'success',
        //     'message' => __('lang.updated'),
        //     'data' => auth('employee')->user(),
        // ], 200);

        $employee = auth('employee')->user();

        $validatedData = $request->validated();

        if ($employee->job_title == 1 || $employee->job_title == 2) {
            unset($validatedData['is_supervisor']);
        }

        $employee->update($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => __('lang.updated'),
            'data' => $employee,
        ], 200);
    }


    public function logout()
    {
        auth('employee')->user()->fcm_token = NULL;
        auth('employee')->user()->save();
        auth('employee')->logout();


        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
        ], 200);
    }

    public function updateFCMToken(Request $request)
    {
        auth('employee')->user()->update([
            'fcm_token' =>  $request->fcm_token ?? NULL,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
            'data' => auth('employee')->user(),
        ], 200);
    }

    public function register(registerEmployee $request)
    {
        $employeeData = $request->validated();
        $employeeData['status'] = '0';
        $employee = Employee::create($employeeData);
        $token = auth('employee')->login($employee);
        $data['user'] = $employee;
        // $data['token'] = $token;
        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);
    }
}
