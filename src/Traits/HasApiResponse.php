<?php

namespace Company\ApiKit\Traits;

use Company\ApiKit\Facades\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * Drop into a base controller for an ergonomic, type-hinted response API
 * without reaching for the facade in every method.
 */
trait HasApiResponse
{
    protected function respondSuccess(mixed $data = null, ?string $message = null, int $status = 200, array $meta = []): JsonResponse
    {
        return ApiResponse::success($data, $message, $status, $meta);
    }

    protected function respondError(?string $message = null, int $status = 400, ?string $code = null, array $extra = []): JsonResponse
    {
        return ApiResponse::error($message, $status, $code, $extra);
    }

    protected function respondValidation(array $errors, ?string $message = null): JsonResponse
    {
        return ApiResponse::validation($errors, $message);
    }

    protected function respondUnauthorized(?string $message = null): JsonResponse
    {
        return ApiResponse::unauthorized($message);
    }

    protected function respondForbidden(?string $message = null): JsonResponse
    {
        return ApiResponse::forbidden($message);
    }

    protected function respondNotFound(?string $message = null): JsonResponse
    {
        return ApiResponse::notFound($message);
    }

    protected function respondPaginated(LengthAwarePaginator $paginator, ?string $message = null, ?callable $transformer = null): JsonResponse
    {
        return ApiResponse::paginate($paginator, $message, $transformer);
    }
}
