<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::all();
        return response()->json([
            'status' => 'success',
            'data' => $countries,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $country = Country::find($id);
        $cityId = $request->input('city_id');
        $city = $country->cities;


        return response()->json([
            'status' => 'success',
            'data' => $city,
        ], 200);
    }
}
