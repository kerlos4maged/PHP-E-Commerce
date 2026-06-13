<?php

namespace App\Http\Controllers;

use App\Filter\ProductFilter;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\Product\ProductResponse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Storage;
use Str;
use function Laravel\Prompts\warning;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // create caching for 1 minute == 60 sec
        $AllProducts = Cache::remember(
            'products',
            60,
            fn() => (new ProductFilter($request))
                ->apply(Product::query())
                ->with(['category'])
                ->paginate($request->per_page ?? 10)
        );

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
        $validatedData = $request->validated();

        // check if upload image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $filename = Str::slug($validatedData['name']) . '-' . time() . '.' . $extension;

            $validatedData['image'] = $file->storeAs('products', $filename, 'public');
        }

        // شيل category_ids قبل create
        $categoryIds = $validatedData['category_ids'] ?? [];

        unset($validatedData['category_ids']);

        $product = Product::create($validatedData);

        // اربط الـ categories
        $product->category()->attach($categoryIds);

        return new ProductResponse($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        //

        $product = Cache::remember(
            "ProductId_" . $request->id,
            60,
            fn() => Product::with(['category'])->find($request->id)
        );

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
        $product = Product::with(['category'])->find($id);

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
            'category',
            'is_active',
        ]));

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $file = $request->file('image');

            $extension = $file->getClientOriginalExtension();

            $filename = Str::slug($product['name']) . '-' . time() . '.' . $extension;

            $product->image = $file->storeAs('products', $filename, 'public');
        }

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
        $product = Product::with(['category'])->findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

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
