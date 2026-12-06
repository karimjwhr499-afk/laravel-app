<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        "name" , "price" , "sku" , "category_id" , "img" , "status" , "stock"
    ];


    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function img(){
        return $this->hasMany(Img::class);
    }

    public function cart(){
        return $this->hasMany(Cart::class) ;
    }

}
