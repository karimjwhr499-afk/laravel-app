<?php

use App\Http\Controllers\api\AdminController;
use App\Http\Controllers\api\AuthAdminController;
use App\Http\Controllers\api\CartController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\ProductsController;
use App\Http\Controllers\api\UserController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// prefix => api
Route::middleware('auth:sanctum')->get('/current-admin', function (Request $request) {

    return response()->json([
        'success' => true,
        'admin' => $request->user()
    ]);
});

Route::controller(AuthAdminController::class)->group(function () {
    Route::get("login/form", "login_form")->name("dashboard.login.form")->withoutMiddleware(AdminAuth::class);
    Route::post("login/check", "login_check")->name("dashboard.login.check")->withoutMiddleware(AdminAuth::class);
    Route::get("logout", "logout")->name("dashboard.logout");
});
// admin api
Route::apiResource("admins", AdminController::class);

// 127.0.0.1:8000/api/admin (get)->index { show admins }
// 127.0.0.1:8000/api/admin (post)->store { insert admins in DB }
// 127.0.0.1:8000/api/admin/5 (get)->show { show one admin }
// 127.0.0.1:8000/api/admin/5 (put)->update { update in DB }
// 127.0.0.1:8000/api/admin/5 (delete)->destroy { delete in DB }


// category api

Route::apiResource("categories", CategoryController::class);


// product api

Route::apiResource("products", ProductsController::class);

Route::apiResource("users", UserController::class);


// cart api

Route::apiResource('carts', CartController::class);
