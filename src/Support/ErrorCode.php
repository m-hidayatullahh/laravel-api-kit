<?php

namespace Company\ApiKit\Support;

use Company\ApiKit\Contracts\ErrorCode as ErrorCodeContract;

/**
 * Default, framework-mapped error codes. Each case owns its HTTP status and a
 * translatable default message. Projects can ship their own enum implementing
 * the ErrorCode contract for domain-specific codes.
 */
enum ErrorCode: string implements ErrorCodeContract
{
    case VALIDATION_FAILED   = 'VALIDATION_FAILED';
    case UNAUTHORIZED        = 'UNAUTHORIZED';
    case FORBIDDEN           = 'FORBIDDEN';
    case NOT_FOUND           = 'NOT_FOUND';
    case BUSINESS_ERROR      = 'BUSINESS_ERROR';
    case TOO_MANY_REQUESTS   = 'TOO_MANY_REQUESTS';
    case SERVER_ERROR        = 'SERVER_ERROR';

    public function code(): string
    {
        return $this->value;
    }

    public function httpStatus(): int
    {
        return match ($this) {
            self::VALIDATION_FAILED => 422,
            self::UNAUTHORIZED      => 401,
            self::FORBIDDEN         => 403,
            self::NOT_FOUND         => 404,
            self::TOO_MANY_REQUESTS => 429,
            self::BUSINESS_ERROR    => 400,
            self::SERVER_ERROR      => 500,
        };
    }

    public function defaultMessage(): string
    {
        $key = strtolower($this->value);
        $translation = trans("api-kit::messages.$key");

        return is_string($translation) && $translation !== "api-kit::messages.$key"
            ? $translation
            : $this->fallbackMessage();
    }

    private function fallbackMessage(): string
    {
        return match ($this) {
            self::VALIDATION_FAILED => 'Validation failed',
            self::UNAUTHORIZED      => 'Unauthorized',
            self::FORBIDDEN         => 'Forbidden',
            self::NOT_FOUND         => 'Resource not found',
            self::TOO_MANY_REQUESTS => 'Too many requests',
            self::BUSINESS_ERROR    => 'Request could not be processed',
            self::SERVER_ERROR      => 'Internal server error',
        };
    }
}
