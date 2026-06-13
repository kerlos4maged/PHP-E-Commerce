<?php

namespace App\Http\Requests\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'parent_id' => 'nullable|exists:categories,id',
            "is_active" => "required|boolean",
            "product_ids" => "required|array",
            "product_ids.*" => "exists:products,id",
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'A name is required',
            'name.string' => 'A name is must be string',
            'name.max' => 'A name is too long',
            'description.required' => 'A description is required',
            'description.string' => 'A description is must be string',
            'is_active.required' => 'An is active is required',
            'is_active.string' => 'An is active is must be true or false',
            'parent_id.exists' => "this is id doesn't exist",
            'product_ids.required' => 'Product ids are required',
            'product_ids.array' => 'Product ids must be an array',
            'product_ids.*.exists' => 'One or more of the selected products do not exist',
        ];
    }
}
