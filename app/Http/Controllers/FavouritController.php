<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favourit;
use Illuminate\Support\Facades\Auth;

class FavouritController extends Controller
{
    public function add_to_favourit(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        $favourit = Favourit::where('user_id', Auth::user()->id)->where('product_id', $request->product_id)->first();
        if ($favourit) {
            return errorResponse("product is already in favourit",400);
        }
         Favourit::create([
            'user_id' => Auth::user()->id,
            'product_id' => $request->product_id,
        ]);
        
        return successResponse(null,"product added to favourit",201);
    }

    public function remove_from_favourit(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        $favourit = Favourit::where('user_id', Auth::user()->id)->where('product_id', $request->product_id)->first();
        if (!$favourit) {
            return errorResponse("product is not in favourit",400);
        }
        $favourit->delete();
        return successResponse(null,"product removed from favourit",200);
    }

    public function get_favourit(Request $request)
    {
        $favourits = Favourit::where('user_id', Auth::user()->id)->with('product')->cursorPaginate(30);
        return successResponse($favourits,"favourits",200);
    }

    public function is_favourit(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        $favourit = Favourit::where('user_id', Auth::user()->id)->where('product_id', $request->product_id)->first();
        if ($favourit) {
            return successResponse(true,"product is in favourit",200);
        }
        return successResponse(false,"product is not in favourit",200);
        
    }
}
