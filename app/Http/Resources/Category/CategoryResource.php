<?php

namespace App\Http\Resources\Category;

use App\Http\Resources\Product\ProductResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    protected int $depth;

    public function __construct($resource, int $depth = 3)
    {
        parent::__construct($resource);
        $this->depth = $depth;
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'parent_id' => $this->parent_id,
            'parent' => $this->when(
                $this->depth > 0 && $this->relationLoaded('parent') && $this->parent,
                function () {
                    return new CategoryResource($this->parent, $this->depth - 1);
                }
            ),
            'products' => $this->when(
                $this->relationLoaded('products') && $this->products->isNotEmpty(),
                function () {
                    return ProductResponse::collection($this->products);
                }
            ),
        ];
    }
}
