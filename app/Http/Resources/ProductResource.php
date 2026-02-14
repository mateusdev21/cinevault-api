<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'rental_price_per_day' => (float) $this->rental_price_per_day,
            'stock_total' => $this->stock_total,
            'stock_available' => $this->stock_available,
            'description' => $this->description,
            'cover_image_url' => $this->cover_image_url,
            'created_at' => $this->created_at,
        ];
    }
}
