<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::all() ;
        return view("dashboard.pages.admins.table" , compact("admins")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.pages.admins.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $admin = $request->except("_token") ;

       if($request->hasFile("img")){
            $imgName =  $request->file("img")->store("images/admins" , "public") ;

            $admin["img"] = $imgName ;


        }
        Admin::create($admin) ;

        return to_route("admin.index") ;


    }

    /**
     * Display the specified resource.


     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {

        return view("dashboard.pages.admins.edite" , compact("admin")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {

        $newAdmin = $request->except("_token" , "_method") ;

        if( $request->hasFile("img") and $admin["img"] != null ){
          $imageName =  $request->file("img")->store("images/admins" , "public");
          $newAdmin["img"] = $imageName ;
          unlink(storage_path("app/public/" . $admin["img"])) ;
          }elseif( $request->hasFile("img")){
              $imageName =  $request->file("img")->store("images/admins" , "public");
              $newAdmin["img"] = $imageName ;
        }

        $admin->update($newAdmin) ;
        return   to_route("admin.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {

    if($admin["img"] != null){
        unlink(storage_path("app/public/" . $admin["img"])) ;
    }

        $admin->delete() ;
        return to_route("admin.index") ;

    }
}
