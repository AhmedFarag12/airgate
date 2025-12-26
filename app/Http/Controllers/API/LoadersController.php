<?php

namespace App\Http\Controllers\API;

use App\Models\LoaderName;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoadersController extends Controller
{
    public function index(){
        return response()->json([
            'message' => 'success',
            'loaders' => LoaderName::all()
        ]);
    }
}
