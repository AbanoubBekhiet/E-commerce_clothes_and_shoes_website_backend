<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Http\Requests\Products\Store;
use App\Http\Requests\Products\Update;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::query()
        ->with([
            'media', 
            'productVariants.media',
            'productVariants.size'
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->cursorPaginate(30);        
        
        $products->through(function ($product) {
            $product->image_url = $product->getFirstMediaUrl('products');
            
            $product->productVariants->transform(function ($variant) {
                $variant->image_url = $variant->getFirstMediaUrl('variants');
                return $variant;
            });

            return $product;
        }); 
        
        return $this->successResponse($products,"products fetched successfully",200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request)
    {
        DB::transaction(function () use ($request) {
            $validatedData = $request->validated();
            $product = Product::create([
                'name' => $validatedData['name'],
                'description' => $validatedData['description'],
                'price' => $validatedData['price'],
                'category_id' => $validatedData['category_id'],
            ]);
            if(isset($request->images)){
                foreach ($request->images as $image) {
                    $product->addMedia($image)->toMediaCollection('products');
                }
            }
            if(isset($request->variants)){
                foreach ($request->variants as $variant) {
                    $variant = $product->productVariants()->create($variant);
                    $variant->addMedia($variant['image'])->toMediaCollection('variants');
                }
            }
            return $this->successResponse($product,"Product created successfully",201);
        });
        return $this->errorResponse("Something went wrong in product creation",500);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::query()
        ->with([
            'media', 
            'productVariants.media',
            'productVariants.size'
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('id', $id)
        ->first();        
        
        if(!$product){
            return $this->errorResponse("Product not found",404);
        }

        $product->through(function ($product) {
            $product->image_url = $product->getFirstMediaUrl('products');
            
            $product->productVariants->transform(function ($variant) {
                $variant->image_url = $variant->getFirstMediaUrl('variants');
                return $variant;
            });

            return $product;
        }); 
        
        return $this->successResponse($product,"Product fetched successfully",200);
    }

    public function update(Update $request, string $id)
    {
        try {
            $product = Product::findOrFail($id);

            DB::transaction(function () use ($request, $product) {
                $validatedData = $request->validated();

                $product->update([
                    'name' => $validatedData['name'] ?? $product->name,
                    'description' => $validatedData['description'] ?? $product->description,
                    'price' => $validatedData['price'] ?? $product->price,
                    'category_id' => $validatedData['category_id'] ?? $product->category_id,
                ]);

                if (isset($validatedData['images'])) {
                    $product->clearMediaCollection('products');
                    foreach ($validatedData['images'] as $image) {
                        $product->addMedia($image)->toMediaCollection('products');
                    }
                }

                if (isset($validatedData['variants'])) {
                    $incomingVariantIds = collect($validatedData['variants'])
                        ->pluck('id')
                        ->filter()
                        ->toArray();

                    $product->productVariants()
                        ->whereNotIn('id', $incomingVariantIds)
                        ->each(function ($variant) {
                            $variant->clearMediaCollection('variants');
                            $variant->delete();
                        });

                    foreach ($validatedData['variants'] as $variantData) {
                        $variant = $product->productVariants()->updateOrCreate(
                            ['id' => $variantData['id'] ?? null],
                            [
                                'color' => $variantData['color'],
                                'size_id' => $variantData['size_id'],
                                'quantity' => $variantData['quantity'],
                                'price_override' => $variantData['price_override'] ?? null,
                            ]
                        );

                        if (isset($variantData['image'])) {
                            $variant->clearMediaCollection('variants');
                            $variant->addMedia($variantData['image'])->toMediaCollection('variants');
                        }
                    }
                }
            });

            $product->load(['media', 'productVariants.media', 'productVariants.size']);

            $product->image_url = $product->getFirstMediaUrl('products');
            $product->productVariants->transform(function ($variant) {
                $variant->image_url = $variant->getFirstMediaUrl('variants');
                return $variant;
            });

            return $this->successResponse($product, "Product and variants updated successfully", 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->errorResponse("Product not found", 404);
        } catch (\Throwable $th) {
            $message = config('app.debug') ? $th->getMessage() : "Something went wrong";
            return $this->errorResponse($message, 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return $this->successResponse(null, "Product deleted successfully", 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->errorResponse("Product not found", 404);

        } catch (\Throwable $th) {
            $message = config('app.debug') ? $th->getMessage() : "Something went wrong";
            return $this->errorResponse($message, 500);
        }
    }

}
