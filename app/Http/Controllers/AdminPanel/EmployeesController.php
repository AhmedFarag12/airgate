<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Airport;
use App\Models\AirLines;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\EmployeeCreateRequest;
use App\Http\Requests\AdminPanel\EmployeeUpdateRequest;

class EmployeesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        return view('AdminPanel.employees.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $airports = Airport::all();
        $airlines = AirLines::all();
        return view('AdminPanel.employees.create' , compact('airports' ,'airlines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeCreateRequest $request)
    {

        $data = $request->validated();

        if ($data['job_title'] == 0) {
            $data['airline_id'] = null;
            $data['airport_id'] = null;
        }

        // if ($request->has('is_supervisor') && $request->is_supervisor && $data['job_title'] == 0) {
        //     $data['job_title'] = 1;
        // }

        if ($request->has('is_supervisor') && $data['job_title'] != 0) {
            $data['is_supervisor'] = false;
        }

        $employee = Employee::create($data);
        return redirect()->route('employees.index')->with('success', __('lang.created'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $airports = Airport::all();
        $airlines = AirLines::all();
        return view('AdminPanel.employees.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeUpdateRequest $request, Employee $employee)
    {
        $data = $request->validated();

        if ($data['job_title'] == 0) {
            $data['airline_id'] = null;
            $data['airport_id'] = null;
        }

        if ($request->has('is_supervisor')) {
            $data['is_supervisor'] = $request->is_supervisor;
        } else {
            $data['is_supervisor'] = false;
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', __('lang.updated'));
    }

    public function destroy(Employee $employee)
    {
        $employee->update([
            'status' => $employee->status=='0'?'1':'0',
        ]);
        return redirect()->route('employees.index')->with('success', __('lang.deleted'));
    }
}
