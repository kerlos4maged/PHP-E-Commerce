<?php

namespace App\Http\Resources\Orders;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'order_number' => $this->order_number,
            'status' => $this->status,

            'shipping' => [
                'name' => $this->shipping_name,
                'address' => $this->shipping_address,
                'city' => $this->shipping_city,
                'state' => $this->shipping_state,
                'zipcode' => $this->shipping_zipcode,
                'country' => $this->shipping_country,
                'phone' => $this->shipping_phone,
            ],

            'payment' => [
                'method' => $this->payment_method,
                'status' => $this->payment_status,
            ],

            'subtotal' => number_format($this->subtotal, 2, '.', ''),
            'tax' => number_format($this->tax, 2, '.', ''),
            'shipping_cost' => number_format($this->shipping_cost, 2, '.', ''),
            'total' => number_format($this->total, 2, '.', ''),

            'notes' => $this->notes,

            'items' => $this->whenLoaded('items', function () {
                return OrderItemResource::collection($this->items);
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
