<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\LoaderName;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\LoaderRequest;
use App\Http\Requests\AdminPanel\UpdateLoaderRequest;

class LoadersController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view loadernames')->only('index');
        $this->middleware('permission:create loadernames')->only('create', 'store');
        $this->middleware('permission:update loadernames')->only('edit', 'update');
        $this->middleware('permission:delete loadernames')->only('destroy');
    }
   /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loaders = LoaderName::get();
        return view('AdminPanel.loaders.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('AdminPanel.loaders.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoaderRequest $request)
    {
        $loader = LoaderName::create($request->validated());
        return redirect()->route('loaders.index')->with('success', __('lang.created'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LoaderName $loader)
    {
        return view('AdminPanel.loaders.edit', get_defined_vars());

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoaderRequest $request , LoaderName $loader)
    {
        $loader->update($request->validated());
        return redirect()->route('loaders.index')->with('success', __('lang.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoaderName $loader)
    {
        $loader->delete();
        return redirect()->route('loaders.index')->with('success', __('lang.deleted'));

    }
}
