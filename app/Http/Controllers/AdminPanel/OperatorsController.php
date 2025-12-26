<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\OperatorRequest;
use App\Http\Requests\AdminPanel\UpdateOperatorRequest;
use App\Models\OpertorName;
use Illuminate\Http\Request;

class OperatorsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view opertatornames')->only('index');
        $this->middleware('permission:create opertatornames')->only('create', 'store');
        $this->middleware('permission:update opertatornames')->only('edit', 'update');
        $this->middleware('permission:delete opertatornames')->only('destroy');
    }

    public function index()
    {
        $operators = OpertorName::get();
        return view('AdminPanel.operators.index', compact('operators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.operators.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OperatorRequest $request)
    {
        $operator = OpertorName::create($request->validated());
        return redirect()->route('operators.index')->with('success', __('lang.created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OpertorName $operator)
    {
        return view('AdminPanel.operators.edit', compact('operator'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOperatorRequest $request, OpertorName $operator)
    {
        $operator->update($request->validated());
        return redirect()->route('operators.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OpertorName $operator)
    {
        $operator->delete();
        return redirect()->route('operators.index')->with('success', __('lang.deleted'));
    }
}
