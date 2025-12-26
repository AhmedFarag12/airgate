<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\OpertorName;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function index(){
        return response()->json([
            'message' => 'success',
            'operators' => OpertorName::all()
        ]);
    }
}
