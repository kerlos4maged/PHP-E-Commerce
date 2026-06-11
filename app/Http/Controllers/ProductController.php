<?php

namespace App\Http\Controllers;

use App\Filter\ProductFilter;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\Product\ProductResponse;
use App\Models\Product;
use Illuminate\Http\Request;
use function Laravel\Prompts\warning;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $AllProducts = (new ProductFilter($request))
            ->apply(Product::query())
            ->paginate($request->per_page ?? 10);
        ;

        return ProductResponse::collection($AllProducts)
            ->additional([
                'success' => true,
                'Product Length' => $AllProducts->count(),
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        //
        $validatedData = $request->validated();

        $product = Product::create($validatedData);

        return new ProductResponse($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        //

        $product = Product::find($request->id);

        if (!$product) {
            return response()->json([
                "status" => "fail",
                "message" => "Product not found"
            ], 404);
        }
        return (new ProductResponse($product))->additional([
            "status" => "success",
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Product not found'
            ], 404);
        }

        $product->update($request->only([
            'name',
            'description',
            'price',
            'stock',
            'sku',
            'is_active',
        ]));

        return (new ProductResponse($product))->additional([
            'status' => 'success',
            'message' => 'Product updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // ✅ soft delete

        return response()->json([
            'status' => 'success',
            'message' => 'Product deleted successfully'
        ], 200);
    }

    public function restore($id)
    {
        // ✅ withTrashed عشان يجيب المحذوفين
        $product = Product::withTrashed()->find($id);

        if (!$product) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Product not found'
            ], 404);
        }

        if (!$product->trashed()) {
            return response()->json([
                'status' => 'fail',
                'message' => 'Product is not deleted'
            ], 400);
        }

        $product->restore();

        return response()->json([
            'status' => 'success',
            'message' => 'Product restored successfully',
            'product' => $product,
        ]);
    }

}
