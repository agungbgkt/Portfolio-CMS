<?php

namespace Server\App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait{
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = 200,
    ) : JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    protected function errorResponse(
        string $message = 'Error',
        int $statusCode = 400,
        mixed $errors = null,
    ) : JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if(!is_null($errors)){
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $statusCode);
    }
}
?>