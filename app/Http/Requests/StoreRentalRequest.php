<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRentalRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'rental_days' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $productIds = collect($this->items)->pluck('product_id');

            if ($productIds->count() !== $productIds->unique()->count()) {
                $validator->errors()->add('items', 'Duplicate product not allowed.');
            }
        });
    }
}
