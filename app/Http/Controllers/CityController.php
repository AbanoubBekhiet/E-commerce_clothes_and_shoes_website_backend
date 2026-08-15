<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Http\Requests\Cities\Store;
use App\Http\Requests\Cities\Update;
class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities=City::cursorPaginate(30);
        return $this->successResponse($cities,"Cities returned successfully",200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request)
    {
        $data = $request->validated();
        $city = City::create($data);
        return $this->successResponse($city,"City created successfully",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $city=City::find($id);
        if($city->isEmpty()){
            return $this->errorResponse("City not found", 404);
        }
        return $this->successResponse($city,"City returned successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, string $id)
    {
        $data = $request->validated();
        $city = City::find($id);
        if($city->isEmpty()){
            return $this->errorResponse("City not found", 404);
        }
        $city->update($data);
        return $this->successResponse($city,"City updated successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $city=City::find($id);
        if($city->isEmpty()){
            return $this->errorResponse("City not found", 404);
        }
        if($city->profiles->isNotEmpty()){
            return $this->errorResponse("City has profiles", 400);
        }
        $city->delete();
        return $this->successResponse(null,"City deleted successfully",200);
    }
}
