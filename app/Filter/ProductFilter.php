<?php

namespace App\Filter;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductFilter
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected Request $request)
    {
    }

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->request->name, fn($q) =>
                $q->where('name', 'like', '%' . $this->request->name . '%')
                ->orwhere('description', 'like', '%' . $this->request->description . '%')

                )

            ->when($this->request->min_price, fn($q) =>
                $q->where('price', '>=', $this->request->min_price))

            ->when($this->request->max_price, fn($q) =>
                $q->where('price', '<=', $this->request->max_price))

            ->when($this->request->is_active, fn($q) =>
                $q->where('is_active', $this->request->is_active))

            ->when($this->request->category_id, fn($q) =>
                $q->where('category_id', $this->request->category_id));
    }
}
