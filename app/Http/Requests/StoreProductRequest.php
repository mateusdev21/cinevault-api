<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'in:action,horror,drama,romance,comedy'],
            'release_year' => ['required', 'integer', 'min:1800', 'max:' . date('Y')],
            'rental_price_per_day' => ['required', 'numeric', 'min:0'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover_image_url' => ['nullable', 'string']
        ];
    }
}
