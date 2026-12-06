<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::guard("hook")->user()->id;


        $cart_item = Cart::where("user_id", $user)->with("product")->get();

        $total = $cart_item->sum(function ($item) {
            return  $item->product->price * $item->quantity;
        });


        return response()->json([
            "success" => true ,
            "message" => "success" ,
            "cartItem" => $cart_item ,
            "total" => $total ,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $user_id = $request->user("hook")->id;



        $product_id = $request["id"];

        $cart_item = Cart::where("product_id", $product_id)->where("user_id", $user_id)->first();


        if ($cart_item) {


            $cart_item["quantity"] += 1;

            $cart_item->save();
        } else {

            Cart::create([
                "user_id" => "$user_id",
                "product_id" => "$product_id",
                "quantity" => 1,
            ]);
        }
        return response()->json([
            "success" => true ,
            "message" => "success add" ,

        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    $request->validate([
        "quantity" => "required|integer|min:1"
    ]) ;

        $cart = Cart::find($id) ;

        $cart->quantity = $request["quantity"] ;

        $cart->save() ;
        return response()->json([
            "success" => true ,
            "message" => "success update" ,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cart = Cart::find($id) ;
        $cart->delete() ;

        return response()->json([
            "success" => true ,
            "message" => "success delete" ,
        ]);
    }
}
