<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResponse extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'image' => $this->getImageUrl(),
            'stock' => $this->stock,
            'sku' => $this->sku,
            'is_active' => $this->is_active,
            'categories' => CategoryResource::collection($this->category),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

        ];
    }


}
