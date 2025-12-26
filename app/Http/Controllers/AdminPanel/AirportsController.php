<?php

namespace App\Http\Controllers\AdminPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\AirLinesUpdateRequest;
use App\Http\Requests\AdminPanel\AirPortsRequest;
use App\Http\Requests\AdminPanel\AirPortsUpdateRequest;
use App\Models\Airport;

class AirportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view airports')->only('index');
        $this->middleware('permission:create airports')->only('create', 'store');
        $this->middleware('permission:update airports')->only('edit', 'update');
        $this->middleware('permission:delete airports')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $airports = Airport::all();
        return view('AdminPanel.airports.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.airports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AirPortsRequest $request)
    {
        $airport   = Airport::create($request->validated());
        return redirect()->route('airports.index')->with('success', __('lang.created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( Airport $airport)
    {
        return view('AdminPanel.airports.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AirPortsUpdateRequest $request, Airport $airport)
    {
        $airport->update($request->validated());
        return redirect()->route('airports.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Airport $airport)
    {
        $airport->delete();
       return redirect()->route('airports.index')->with('success', __('lang.deleted'));
    }
}
