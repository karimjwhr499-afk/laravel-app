<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all() ;
        return view("dashboard.pages.users.table", compact("users")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.pages.users.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user = $request->except("_token") ;

        if( $request->hasFile("img") ){
          $imageName =  $request->file("img")->store("images/users" , "public");
          $user["img"] = $imageName ;
        }

        User::create($user) ;

        return to_route("user.index") ;

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view("dashboard.pages.users.edite" , compact("user")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {


        $newUser = $request->except("_token" , "_method") ;

        if( $request->hasFile("img") and $user["img"] != null ){
          $imageName =  $request->file("img")->store("images/users" , "public");
          $newUser["img"] = $imageName ;
            unlink(storage_path("app/public/" . $user["img"])) ;
          }elseif( $request->hasFile("img")){
              $imageName =  $request->file("img")->store("images/users" , "public");
              $newUser["img"] = $imageName ;

        }

        $user->update($newUser) ;
        return   to_route("user.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $img = $user['img']  ;

        unlink(storage_path("app/public/" . $img)) ;

        $user->delete() ;

        return to_route("user.index") ;
    }
}
