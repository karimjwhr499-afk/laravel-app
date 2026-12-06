<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            "name" => "required|string|min:3",
            "email" => "required|email|unique:users,email" ,
            "password" => "required|min:6|same:confirm" ,
            "phone" => "required|numeric|starts_with:010,011,012,015|unique:users,phone",
            "age"=> "required|integer|between:15,80" ,
            "city" => "required|min:3",
            "img" => "image|mimes:png,jpg" ,
            "role" => "required|in:customer,vendor,admin" ,
        ];
    }
}
