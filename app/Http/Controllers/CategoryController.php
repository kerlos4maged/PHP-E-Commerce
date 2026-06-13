<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::with(['parent', 'products'])->paginate(10);

        return CategoryResource::collection($categories)->additional(
            [
                'status' => "success",
                'message' => 'Category retrieved successfully',
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        //

        $categoryValidated = $request->validated();

        $category = Category::create($categoryValidated);

        return (new CategoryResource($category))->additional([
            'status' => "success",
            'message' => 'Category created successfully',
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $category = Category::with(['parent', 'products'])->find($id);

        if (!$category) {
            return response()->json([
                "status" => "faild",
                "message" => "category not found",
            ], 404);
        }

        return (new CategoryResource($category))->additional(
            [
                'status' => "success",
                'message' => 'Category retrieved successfully',
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        //

        $categoryItem = Category::with(['parent', 'products'])->find($id);

        if (!$categoryItem) {
            return response()->json([
                "status" => "Faild",
                "message" => "category not found",
            ], 404);
        }


        $categoryItem->update($request->only([
            'name',
            'description',
            'is_active',
            'parent_id'
        ]));

        return (new CategoryResource($categoryItem))->additional(
            [
                'status' => "success",
                'message' => 'Category Updated Successfully',
            ]
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //

        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                "status" => "faild",
                "message" => "category not found"
            ], 404);
        }
        // tech -> pc -> gamming -> headphone-gamming
        foreach ($category->children as $child) {
            $child->parent_id = $category->parent_id;
            $child->save();
        }

        $category->delete();
        return response()->json([
            "status" => "success",
            "message" => "category deleted successfully"
        ], 200);
    }
}
