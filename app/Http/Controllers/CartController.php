<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Img;
use App\Models\Product;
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

        $products = Cart::where("user_id", $user)->with("product")->get();

        $total = $products->sum(function ($item) {
            return  $item->product->price * $item->quantity;
        });

        // return $user ;

        return view("dashboard.pages.cart", compact("products", "total"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        return to_route("cart.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $cart->quantity = $request["quantity"];
        $cart->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();

        return to_route("cart.index");
    }
}
