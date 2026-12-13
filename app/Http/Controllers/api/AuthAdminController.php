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
            $admin = Auth::guard("hook")->user();
            $token = call_user_func([$admin, 'createToken'], 'admin-token')->plainTextToken;

            return response()->json([
                "success" => true,
                "message" => "success auth",
                "admin" => $admin,
                "token" => $token,
            ], 200);
        } else {
            return response()->json([
                "success" => false,
                "message" => " field auth"
            ], 402);
        }
    }

    public function current_admin()
    {
        $admin = Auth::guard("hook")->user();

        if ($admin) {
            return response()->json([
                "admin" => $admin,
            ]);
        } else {
            return response()->json([
                "success" => false,
                "message" => " field auth"
            ], 402);
        }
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
