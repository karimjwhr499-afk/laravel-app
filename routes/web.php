<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminAuth::class)->prefix("dashboard")->group(function(){

     Route::get('/index', function () {
         return view('dashboard.pages.index');
     })->name("dashboard.index");

     Route::controller(AuthAdminController::class)->group(function(){
        Route::get("login/form" , "login_form")->name("admin.login.form")->withoutMiddleware(AdminAuth::class) ;
        Route::post("login/check" , "login_check")->name("admin.login.check")->withoutMiddleware(AdminAuth::class) ;
        Route::get("current-admin" , "current_admin")->name("admin.current")->withoutMiddleware(AdminAuth::class) ;
        Route::get("logout" , "logout")->name("admin.logout") ;
     });

     Route::resource( "admin" ,AdminController::class) ;
     Route::resource("category" , CategoryController::class) ;
     Route::resource("product" , ProductController::class) ;
     Route::resource("user" , UserController::class) ;
     Route::resource("cart" , CartController::class) ;

}) ;




