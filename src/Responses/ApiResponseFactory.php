<?php

namespace Company\ApiKit\Responses;

use Company\ApiKit\Contracts\ResponseFactory as ResponseFactoryContract;
use Company\ApiKit\Pagination\PaginationBuilder;
use Company\ApiKit\Support\ErrorCode;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * High-level convenience API bound behind the ApiResponse facade. Each method
 * delegates to ResponseBuilder so the envelope format stays defined in exactly
 * one place.
 */
class ApiResponseFactory implements ResponseFactoryContract
{
    public function __construct(private readonly array $config = [])
    {
    }

    public function success(mixed $data = null, ?string $message = null, int $status = 200, array $meta = []): JsonResponse
    {
        return $this->builder()
            ->success()
            ->message($message ?? $this->message('success'))
            ->data($data)
            ->meta($meta)
            ->status($status)
            ->toResponse();
    }

    public function error(?string $message = null, int $status = 400, ?string $code = null, array $extra = []): JsonResponse
    {
        $message ??= $status >= 500
            ? $this->message('server_error')
            : $this->message('business_error');

        return $this->builder()
            ->failed()
            ->message($message)
            ->code($code ?? ErrorCode::BUSINESS_ERROR->code())
            ->meta($extra)
            ->status($status)
            ->toResponse();
    }

    public function validation(array $errors, ?string $message = null, int $status = 422): JsonResponse
    {
        return $this->builder()
            ->failed()
            ->message($message ?? $this->message('validation_failed'))
            ->code(ErrorCode::VALIDATION_FAILED->code())
            ->errors($errors)
            ->status($status)
            ->toResponse();
    }

    public function unauthorized(?string $message = null): JsonResponse
    {
        return $this->fromCode(ErrorCode::UNAUTHORIZED, $message);
    }

    public function forbidden(?string $message = null): JsonResponse
    {
        return $this->fromCode(ErrorCode::FORBIDDEN, $message);
    }

    public function notFound(?string $message = null): JsonResponse
    {
        return $this->fromCode(ErrorCode::NOT_FOUND, $message);
    }

    public function paginate(LengthAwarePaginator $paginator, ?string $message = null, ?callable $transformer = null): JsonResponse
    {
        $page = (new PaginationBuilder($this->config))->build($paginator, $transformer);

        return $this->builder()
            ->success()
            ->message($message ?? $this->message('success'))
            ->data($page['data'])
            ->meta($page['meta'])
            ->links($page['links'])
            ->status(200)
            ->toResponse();
    }

    private function builder(): ResponseBuilder
    {
        return ResponseBuilder::make($this->config);
    }

    private function fromCode(ErrorCode $errorCode, ?string $message): JsonResponse
    {
        return $this->builder()
            ->failed()
            ->message($message ?? $errorCode->defaultMessage())
            ->code($errorCode->code())
            ->status($errorCode->httpStatus())
            ->toResponse();
    }

    private function message(string $key): string
    {
        $translation = trans("api-kit::messages.$key");

        return is_string($translation) && $translation !== "api-kit::messages.$key"
            ? $translation
            : $key;
    }
}
