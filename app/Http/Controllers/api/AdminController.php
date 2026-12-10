<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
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
        $admins = Admin::all();


        return response()->json($admins);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $admin = $request->except("_token");

        if ($request->hasFile("img")) {
            $imgName =  $request->file("img")->store("images/admins", "public");

            $admin["img"] = $imgName;
        }
        Admin::create($admin);
        return response()->json([
            "message" => "success insert "
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin =  Admin::find($id);
        return response()->json($admin);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $admin = Admin::findOrFail($id);

        $data = $request->except(["_token", "_method", "img"]);

        if ($request->hasFile("img")) {
            $imgName = $request->file("img")->store("images/admins", "public");
            $data["img"] = $imgName;

            if ($admin->img && $admin->img !== '[]') {
                $oldPath = public_path('storage/' . $admin->img);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
        } else {
            $data["img"] = null;
        }

        $admin->update($data);

        return response()->json([
            "message" => "success update"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Admin::find($id)->delete();
        return response()->json([
            "message" => "Success delete"
        ]);
    }
}
