<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => "required|min:3" ,
            'sku' => "required|min:3" ,
            'price' => "required|integer|min:1",
            "stock" => "required|integer|min:1" ,
            "img" => "required|array",
            "img.*" => "required|image|mimes:png,jpg" ,
            "category_id" => "required|exists:categories,id" ,
            "status" => "required|in:active,inactive" ,
        ];
    }
}
