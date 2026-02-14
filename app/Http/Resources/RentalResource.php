<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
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
            'user' => new UserResource($this->whenLoaded('user')),
            'rental_date' => $this->rental_date,
            'due_date' => $this->due_date,
            'return_date' => $this->return_date,
            'status' => $this->status,
            'total_amount' => (float) $this->total_amount,
            'late_fee' => (float) $this->late_fee,
            'items' => RentalItemResource::collection(
                $this->whenLoaded('rentalItems')
            ),
            'payment' => new PaymentResource(
                $this->whenLoaded('payment')
            ),
            'created_at' => $this->created_at,
        ];
    }
}
