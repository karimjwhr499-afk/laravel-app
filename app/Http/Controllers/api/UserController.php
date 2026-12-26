<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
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
        $users = User::all();

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user = $request->except("_token");

        if ($request->hasFile("img")) {
            $imageName =   $request->file("img")->store("images/users", "public");
            $user["img"] = $imageName;
        }

        User::create($user);

        return response()->json([
            "success" => true,
            "message" => "success add"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::find($id);

        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->except(["_token", "_method", "img"]);

        if ($request->hasFile("img")) {
            $imgName = $request->file("img")->store("images/users", "public");
            $user["img"] = $imgName;

            if ($user->img && $user->img !== '[]') {
                $oldPath = public_path('storage/' . $user->img);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        $user->update($data);

        return response()->json([
            "success" => true,
            "message" => "success update",
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if ($user["img"]) {

            unlink(storage_path("app/public/" . $user["img"]));
        }


        $user->delete();

        return response()->json([
            "success" => true,
            "message" => "success delete"
        ]);
    }
}
