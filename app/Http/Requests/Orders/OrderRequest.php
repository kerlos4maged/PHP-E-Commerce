<?php

namespace App\Http\Requests\Orders;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'nullable|string|max:100',
            'shipping_zipcode' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'shipping_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,card,wallet',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_name.required' => 'Please enter the recipient name.',
            'shipping_name.max' => 'The name must not exceed 255 characters.',

            'shipping_address.required' => 'Please enter the shipping address.',
            'shipping_address.max' => 'The address must not exceed 255 characters.',

            'shipping_city.required' => 'Please enter the city.',
            'shipping_city.max' => 'The city name must not exceed 100 characters.',

            'shipping_state.max' => 'The state name must not exceed 100 characters.',

            'shipping_zipcode.required' => 'Please enter the zip code.',
            'shipping_zipcode.max' => 'The zip code must not exceed 20 characters.',

            'shipping_country.required' => 'Please enter the country.',
            'shipping_country.max' => 'The country name must not exceed 100 characters.',

            'shipping_phone.required' => 'Please enter a contact phone number.',
            'shipping_phone.max' => 'The phone number must not exceed 20 characters.',

            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'The selected payment method is invalid. Allowed: cash on delivery, card, or wallet.',

            'notes.max' => 'Notes must not exceed 500 characters.',
        ];
    }
}
