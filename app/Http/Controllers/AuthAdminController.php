<?php

namespace App\Http\Controllers;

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
            return to_route("dashboard.index");
        } else {
            return to_route("admin.login.form");
        }
    }

    public function logout()
    {
        Auth::guard("hook")->logout();
        return to_route("admin.login.form");
    }
}
