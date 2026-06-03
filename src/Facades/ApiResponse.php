<?php

namespace Company\ApiKit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Http\JsonResponse success(mixed $data = null, ?string $message = null, int $status = 200, array $meta = [])
 * @method static \Illuminate\Http\JsonResponse error(?string $message = null, int $status = 400, ?string $code = null, array $extra = [])
 * @method static \Illuminate\Http\JsonResponse validation(array $errors, ?string $message = null, int $status = 422)
 * @method static \Illuminate\Http\JsonResponse unauthorized(?string $message = null)
 * @method static \Illuminate\Http\JsonResponse forbidden(?string $message = null)
 * @method static \Illuminate\Http\JsonResponse notFound(?string $message = null)
 * @method static \Illuminate\Http\JsonResponse paginate(\Illuminate\Contracts\Pagination\LengthAwarePaginator $paginator, ?string $message = null, ?callable $transformer = null)
 *
 * @see \Company\ApiKit\Responses\ApiResponseFactory
 */
class ApiResponse extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'api-kit.response';
    }
}
