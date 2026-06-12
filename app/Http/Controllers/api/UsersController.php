<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function profile(Request $request)
    {
        $toReturn = array();
        $toReturn['user'] = Auth::user();

        return response()->json([
            'data' => $toReturn,
            'status' => 'success'
        ], 200);
    }
}
