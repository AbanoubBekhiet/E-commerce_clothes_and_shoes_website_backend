<?php

namespace App\Http\Requests\Cities;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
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
            "name"=>"required|string|max:30|unique:cities,name",
            "shipping_price"=>"required|numeric",
            "allowed_shipping"=>"required|boolean",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required"=>"Name is required",
            "name.string"=>"Name must be a string",
            "name.max"=>"Name must be at most 30 characters",
            "name.unique"=>"Name already exists",
            "shipping_price.required"=>"Shipping price is required",
            "shipping_price.numeric"=>"Shipping price must be a number",
            "allowed_shipping.required"=>"Allowed shipping is required",
            "allowed_shipping.boolean"=>"Allowed shipping must be a boolean",
        ];
    }
}
