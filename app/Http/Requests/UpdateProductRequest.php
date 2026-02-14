<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:150'],
            'genre' => ['sometimes', 'string', 'max:100'],
            'release_year' => ['sometimes', 'integer', 'min:1900', 'max:' . date('Y')],
            'rental_price_per_day' => ['sometimes', 'numeric', 'min:0'],
            'stock_total' => ['sometimes', 'integer', 'min:0'],
            'description' => ['sometimes', 'string'],
            'cover_image_url' => ['sometimes', 'string']
        ];
    }
}
