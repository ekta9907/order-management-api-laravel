<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'At least one product is required.',
            'items.array' => 'Items must be an array.',
            'items.min' => 'An order must contain at least one item.',

            'items.*.product_id.required' => 'Product ID is required.',
            'items.*.product_id.integer' => 'Product ID must be an integer.',
            'items.*.product_id.distinct' => 'Duplicate products are not allowed.',
            'items.*.product_id.exists' => 'The selected product does not exist.',

            'items.*.quantity.required' => 'Product quantity is required.',
            'items.*.quantity.integer' => 'Quantity must be an integer.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}
