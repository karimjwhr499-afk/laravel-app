<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount("product")->get() ;
        return response()->json($categories) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            "name" => "required|min:3|unique:categories,name" ,
            "sku" => "required|min:3|unique:categories,sku" ,
        ]);
        Category::create($request->except("_token")) ;
        return response()->json([
            "message" => "success insert"
        ]) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id) ;
        return response()->json($category) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id)  ;

        $category->update($request->except("_token" , "_method")) ;
        return response()->json([
            "message" => "Success update"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Category::find($id)->delete() ;
        return response()->json([
            "message" => "success delete"
        ]);
    }
}
