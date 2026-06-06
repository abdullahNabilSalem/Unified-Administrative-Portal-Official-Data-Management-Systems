<?php

namespace App\Http\Controllers\Api;

trait ApiResponseTrait { 
    public function successResponse($data, $message, $code)
    {
        return response()->json([
            "data" => $data,
            "message" => $message,
            "status" => $code
        ]);
    }

    public function errorResponse($data, $message, $code)
    {
        return response()->json([
            "data" => $data,
            "message" => $message,
            "status" => $code
        ]);
    }

    public function notFound($message = "Not Found")
    {
        return $this->errorResponse(null, $message, 404);
    }   
}