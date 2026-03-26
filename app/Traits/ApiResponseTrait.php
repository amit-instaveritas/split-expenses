<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\Paginator;

trait ApiResponseTrait
{
    /**
     * Return a success response
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $statusCode);
    }

    /**
     * Return an error response
     */
    protected function errorResponse(
        string $message = 'Error',
        int $statusCode = 400,
        mixed $data = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
        ], $statusCode);
    }

    /**
     * Return a paginated response
     */
    protected function paginatedResponse(
        Paginator $paginator,
        string $message = 'Success',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'pagination' => [
                'total' => $paginator->total(),
                'count' => $paginator->count(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'total_pages' => ceil($paginator->total() / $paginator->perPage()),
            ],
            'message' => $message,
        ], $statusCode);
    }

    /**
     * Return a validation error response
     */
    protected function validationErrorResponse(array $errors, string $message = 'Validation failed'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'data' => $errors,
            'message' => $message,
        ], 422);
    }
}
