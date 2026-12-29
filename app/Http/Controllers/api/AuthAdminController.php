<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthAdminController extends Controller
{

   public function login_check(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('hook')->attempt($credentials)) {

        $request->session()->regenerate();

        $admin = Auth::guard('hook')->user();

        return response()->json([
            "success" => true,
            "message" => "Login successful",
            "admin" => $admin ,

        ], 200);

    }

    return response()->json([
        "success" => false,
        "message" => "Invalid email or password"
    ], 401);
}


    public function admin(){
       $admin = Auth::guard('hook')->user();
       return response()->json([
        'admin' => $admin
       ]);
    }

    public function logout()
    {
        Auth::guard("hook")->logout();
        return response()->json([
            "success" => true,
            "message" => "success logout"
        ]);
    }
}
