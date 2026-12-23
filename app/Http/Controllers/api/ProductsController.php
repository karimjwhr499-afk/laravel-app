<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductsRequest;
use App\Models\Img;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with("category" , "img")->get() ;

        return response()->json($products) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductsRequest $request)
    {
        $product = Product::create($request->except("_token" , "img"));
        $product_id = $product->id ;

                foreach($request["img"] as $image){
                 $imgName =   $image->store("images/products" , "public");
            Img::create([
                "ImgName" => $imgName ,
                "product_id" => $product_id ,
            ]);
         }


        return response()->json([
            "message" => "success insert"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id) ;

        return response()->json($product) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $product = Product::find($id) ;

            $product->update($request->except("_token" , "_method" , "img")) ;

            $product_id = $product->id ;

            if( $request->hasFile("img") ){

                foreach($request["img"] as $img){
                    $imgName = $img->store("images/products" , 'public') ;
                    Img::create([
                        "ImgName" => $imgName ,
                        "product_id" => $product_id ,
                    ]);
                }
            }

            return response()->json([
                "success" => true ,
                "message" => "success update"
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            "message" => "Product not found"
        ], 404);
    }

    $images = Img::where("product_id", $product->id)->get();

    foreach ($images as $img) {
        $imagePath = storage_path("app/public/" . $img->ImgName);

        if ($img->ImgName && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $img->delete(); 
    }

    $product->delete();

    return response()->json([
        "message" => "success delete"
    ]);
}

}
