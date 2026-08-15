<?php

namespace App\Http\Requests\Carts;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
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
            'product_variant_id' => 'required|exists:product_variants,id',
            'price_at_addition' => 'required|decimal:2',
            'quantity' => 'required|integer',
        ];
    }

    public function messages(): array{
        return [
            'product_variant_id.required' => 'Product variant is required', 
            'product_variant_id.exists' => 'Product variant does not exist', 
            'price_at_addition.required' => 'Price at addition is required', 
            'price_at_addition.decimal' => 'Price at addition must be a decimal', 
            'quantity.required' => 'Quantity is required', 
            'quantity.integer' => 'Quantity must be an integer',
        ];
    }
}
