<?php

namespace App\Http\Controllers\API;

use App\Models\airline;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AirLines;

class AirlinesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $airlines = AirLines::all();
        return response()->json([
            'status' => 'success',
            'data' => $airlines,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $airline = AirLines::with(['country', 'city'])->find($id);

        if (!$airline) {
            return response()->json([
                'status' => 'failed',
                'message' => trans('lang.No airline found'),
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $airline,
        ], 200);
    }


}
