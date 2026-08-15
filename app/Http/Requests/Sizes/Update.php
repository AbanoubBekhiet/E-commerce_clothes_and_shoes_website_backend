<?php

namespace App\Http\Requests\Sizes;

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
            "name"=>"required|string|max:20|unique:sizes,name,{$this->id}",
            "size_to"=>"required|numeric",
            "size_from"=>"required|numeric"
        ];
    }

    public function messages(): array
    {
        return [
            "name.required"=>"Name is required",
            "name.string"=>"Name must be a string",
            "name.max"=>"Name must be at most 20 characters",
            "name.unique"=>"Name already exists",
            "size_to.required"=>"Size to is required",
            "size_to.numeric"=>"Size to must be a number",
            "size_from.required"=>"Size from is required",
            "size_from.numeric"=>"Size from must be a number"
        ];
    }
}
