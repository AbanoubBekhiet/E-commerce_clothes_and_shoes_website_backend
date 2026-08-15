<?php

namespace App\Http\Requests\Products;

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
            "id"=>"required|exists:products,id",
            "name"=>"sometimes|string|max:255",
            "description"=>"sometimes|string",
            "price"=>"sometimes|numeric|min:0",
            "category_id"=>"sometimes|exists:categories,id",
            "images"=>"sometimes|array",
            "images.*"=>"image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "variants"=>"sometimes|array",
            "variants.*"=>"array",
            "variants.*.id"=>"sometimes|exists:product_variants,id",
            "variants.*.price_override"=>"nullable|numeric|min:0",
            "variants.*.color"=>"required|string|max:255",
            "variants.*.size_id"=>"required|exists:sizes,id",
            "variants.*.quantity"=>"required|integer|min:0",
            "variants.*.image"=>"sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ];
    }

    public function messages()
    {
        return [
            "name.sometimes"=>"Please enter a product name",
            "name.string"=>"The name field must be a string",
            "name.max"=>"The name field must be at most 255 characters",
            "description.sometimes"=>"Please enter a product description",
            "description.string"=>"The description field must be a string",
            "price.sometimes"=>"Please enter a product price",
            "price.numeric"=>"The price field must be a number",
            "price.min"=>"The price field must be at least 0",
            "category_id.sometimes"=>"Please select a category",
            "category_id.exists"=>"The selected category is invalid",
            "images.sometimes"=>"Please select at least one image",
            "images.array"=>"The images field must be an array",
            "images.*.image"=>"The images field must be an image",
            "images.*.mimes"=>"The images field must be an image of type jpeg, png, jpg, gif, or svg",
            "images.*.max"=>"The images field must be at most 2MB in size",
            "variants.sometimes"=>"Please select at least one variant",
            "variants.array"=>"The variants field must be an array",
            "variants.*.array"=>"The variants field must be an array",
            "variants.*.id.sometimes"=>"Please enter a variant id",
            "variants.*.id.exists"=>"The selected variant is invalid",
            "variants.*.price_override.nullable"=>"Please enter a price override for each variant",
            "variants.*.price_override.numeric"=>"The price override field must be a number",
            "variants.*.price_override.min"=>"The price override field must be at least 0",
            "variants.*.color.required"=>"Please enter a color for each variant",
            "variants.*.color.string"=>"The color field must be a string",
            "variants.*.color.max"=>"The color field must be at most 255 characters",
            "variants.*.size_id.required"=>"Please select a size for each variant",
            "variants.*.size_id.exists"=>"The selected size is invalid",
            "variants.*.quantity.required"=>"Please enter a quantity for each variant",
            "variants.*.quantity.integer"=>"The quantity field must be an integer",
            "variants.*.quantity.min"=>"The quantity field must be at least 0",
            "variants.*.image.sometimes"=>"Please select an image for each variant",
            "variants.*.image.image"=>"The image field must be an image",
            "variants.*.image.mimes"=>"The image field must be an image of type jpeg, png, jpg, gif, or svg",
            "variants.*.image.max"=>"The image field must be at most 2MB in size",
        ];
    }
}
