<?php

namespace Company\ApiKit\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

interface ResponseFactory
{
    public function success(mixed $data = null, ?string $message = null, int $status = 200, array $meta = []): JsonResponse;

    public function error(?string $message = null, int $status = 400, ?string $code = null, array $extra = []): JsonResponse;

    public function validation(array $errors, ?string $message = null, int $status = 422): JsonResponse;

    public function unauthorized(?string $message = null): JsonResponse;

    public function forbidden(?string $message = null): JsonResponse;

    public function notFound(?string $message = null): JsonResponse;

    public function paginate(LengthAwarePaginator $paginator, ?string $message = null, ?callable $transformer = null): JsonResponse;
}
