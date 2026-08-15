<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Sizes\Store;
use App\Http\Requests\Sizes\Update;
use App\Models\Size;
class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sizes=Size::cursorPaginate(30);
        return $this->successResponse($sizes,"Sizes fetched successfully",200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request)
    {
        $date=$request->validated();
        $size=Size::create($date);
        return $this->successResponse($size,"Size created successfully",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $size=Size::find($id);
        if($size->isEmpty()){
            return $this->errorResponse("Size not found", 404);
        }
        return $this->successResponse($size,"Size fetched successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, string $id)
    {
        $size=Size::find($id);
        if($size->isEmpty()){
            return $this->errorResponse("Size not found", 404);
        }
        $date=$request->validated();
        $size->update($date);
        return $this->successResponse($size,"Size updated successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $size=Size::find($id);
        if($size->isEmpty()){
            return $this->errorResponse("Size not found", 404);
        }
        if($size->productVariants->isNotEmpty()){
            return $this->errorResponse("Size cannot be deleted because it has product variants", 400);
        }
        $size->delete();
        return $this->successResponse($size,"Size deleted successfully",200);
    }
}
