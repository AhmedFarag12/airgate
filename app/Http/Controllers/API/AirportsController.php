<?php

namespace App\Http\Controllers\API;

use App\Models\airline;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\airports;

class AirportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $airports = Airport::all();
        return response()->json([
            'status' => 'success',
            'data' => $airports,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $airport = Airport::with(['country', 'city'])->find($id);

        if (!$airport) {
            return response()->json([
                'status' => 'failed',
                'message' => trans('lang.No airport found'),
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $airport,
        ], 200);
    }


}
