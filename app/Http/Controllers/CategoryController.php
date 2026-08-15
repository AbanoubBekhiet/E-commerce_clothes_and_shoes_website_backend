<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Categories\Store;
use App\Http\Requests\Categories\Update;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('products')->cursorPaginate(30);
        $categories->each(function($category){
            $category->image_url = $category->getFirstMediaUrl('categories');
        });

        if($categories->isEmpty()){
            return $this->errorResponse("No categories found", 404);
        }
        return $this->successResponse($categories,"Categories returned successfully",200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request)
    {
        $data = $request->validated();
        $category = Category::create($data);
        if($request->hasFile('image')) {
            $category->addMedia($request->file('image'))->toMediaCollection('categories');
        }
        $category->refresh();
        return $this->successResponse($category,"Category created successfully",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id)->with('products')->get();

        $category->products->each(function($product){
            $product->image_url = $product->getFirstMediaUrl('products');
        });
        $category->image_url = $category->getFirstMediaUrl('categories');
        if($category->isEmpty()){
            return $this->errorResponse("Category not found", 404);
        }
        return $this->successResponse($category,"Category returned successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, string $id)
    {
        $data = $request->validated();
        $category = Category::findOrFail($id);
        if($category->isEmpty()){
            return $this->errorResponse("Category not found", 404);
        }
        $category->update($data);
        if($request->hasFile('image')) {
            $category->clearMediaCollection('categories');
            $category->addMedia($request->file('image'))->toMediaCollection('categories');
        }
        $category->refresh();
        return $this->successResponse($category,"Category updated successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        if($category->isEmpty()){
            return $this->errorResponse("Category not found", 404);
        }
        if($category->products->isNotEmpty()){
            return $this->errorResponse("Category has products", 400);
        }
        $category->delete();
        return $this->successResponse(null,"Category deleted successfully",200);
    }
}
