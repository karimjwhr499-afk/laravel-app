<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthAdminController extends Controller
{
    public function login_form()
    {
        return view("dashboard.pages.login");
    }

    public function login_check(Request $request)
    {
        $admin = $request->except("_token");

        if (Auth::guard("hook")->attempt($admin)) {
            return response()->json([
                "success" => true ,
                "message" => "success auth"
            ]);

        } else {
            return response()->json([
                "success" => false ,
                "message" => " field auth"
            ]);
        }


    }

    public function logout()
    {
        Auth::guard("hook")->logout();
        return response()->json([
            "success" => true ,
            "message" => "success logout"
         ]);
    }
}
