<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\AirLines;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\AirLinesRequest;
use App\Http\Requests\AdminPanel\AirLinesUpdateRequest;

class AirLinesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view airlines')->only('index');
        $this->middleware('permission:create airlines')->only('create', 'store');
        $this->middleware('permission:update airlines')->only('edit', 'update');
        $this->middleware('permission:delete airlines')->only('destroy');
    }

    public function index()
    {
        $airlines = AirLines::all();
        return view('AdminPanel.airlines.index', get_defined_vars());
    }
    public function create()
    {
        return view('AdminPanel.airlines.create');
    }

    public function store(AirLinesRequest $request)
    {
        $airline = AirLines::create($request->validated());
        return redirect()->route('airlines.index')->with('success', __('lang.created'));
    }

    public function edit(AirLines $airline)
    {

        return view('AdminPanel.airlines.edit', get_defined_vars());
    }

    public function update(AirLinesUpdateRequest $request, AirLines $airline)
    {
        $airline->update($request->validated());
        return redirect()->route('airlines.index')->with('success', __('lang.updated'));
    }

    public function destroy(AirLines $airline)
    {
       $airline->delete();
       return redirect()->route('airlines.index')->with('success', __('lang.deleted'));
    }
}
