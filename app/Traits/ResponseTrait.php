<?php

namespace App\Traits;

trait ResponseTrait
{
    public function successResponse($data, $message = null, $code = 200)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
        ], $code);
    }
    public function errorResponse($message = null, $code = 500)
    {
        return response()->json([
            'message' => $message,
        ], $code);
    }
}
