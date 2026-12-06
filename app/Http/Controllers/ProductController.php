<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductsRequest;
use App\Models\Category;
use App\Models\Img;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = Product::with("category" , "img")->get();
        return view("dashboard.pages.products.table" , compact("products")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all() ;
        return view("dashboard.pages.products.add" , compact("categories")) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductsRequest $request)
    {
        // product
        $product = Product::create($request->except("_token" , "img")) ;
        $product_id = $product["id"] ;
        //img
        foreach($request["img"] as $image){
          $imgName =   $image->store("images/products" , "public");
            Img::create([
                "ImgName" => $imgName ,
                "product_id" => $product_id ,
            ]);
         }

         return to_route("product.index") ;

    }

    /**
     * Display the specified resource.

     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $category = Category::all() ;
        return view("dashboard.pages.products.edite" , compact("product" , "category")) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {

        $newProduct = $request->except("_token" , "_method", "img") ;

        if( $request->hasfile("img") ){

            foreach($request->file("img") as $img){
                $imgName =  $img->store("images/products" , "public") ;
                Img::create([
                    "ImgName" => $imgName ,
                    "product_id" => $product["id"] ,
                    ]) ;
           }
        }


        $product->update($newProduct) ;
        return to_route("product.index") ;

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $images =  Img::where("product_id", $product["id"])->get(); ;

        foreach($images as $img){
            unlink(storage_path("app/public/" . $img["ImgName"])) ;
        }

        $product->delete() ;
        return to_route("product.index") ;
    }
}
