<?php

namespace App\Http\Requests\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            "is_active" => "sometimes|boolean",
            "parent_id" => "sometimes|exists:categories,id",
            "products" => "sometimes|array",
            "products.*" => "exists:products,id",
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
            'name.string' => 'A name is must be string',
            'name.max' => 'A name is too long',
            'description.string' => 'A description is must be string',
            'is_active.string' => 'An is active is must be true or false',
            'parent_id.exists' => "The selected parent id is invalid",
            'products.array' => 'The products must be an array',
            'products.*.exists' => 'One or more of the selected products do not exist',
        ];
    }
}
