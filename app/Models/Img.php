<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Img extends Model
{
    protected $fillable = [
        "ImgName" , "product_id"
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
