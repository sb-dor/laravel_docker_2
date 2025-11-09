<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function simple_json(Request $request)
    {
        return response()->json([
            'success' => true,
            'name' => $request->get('name'),
            'users' => User::get(),
        ]);
    }
}
