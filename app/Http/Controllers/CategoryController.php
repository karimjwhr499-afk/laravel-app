<?php

namespace App\Http\Controllers;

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
        //  return $categories ; 
         return view("dashboard.pages.categories.category" , compact("categories")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view("dashboard.pages.categories.category") ;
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

        return to_route("category.index") ;
    }

    /**
     * Display the specified resource.

     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view("dashboard.pages.categories.category") ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        return $request ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return to_route("category.index") ;
    }
}
