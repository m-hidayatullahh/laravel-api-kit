<?php

namespace Company\ApiKit\Exceptions;

use Company\ApiKit\Support\ErrorCode;
use Exception;
use Throwable;

/**
 * Base exception that maps cleanly onto the standardized error envelope.
 * Throwing this anywhere in the app yields a consistent response, no try/catch
 * required in controllers.
 */
class ApiException extends Exception
{
    public function __construct(
        string $message = '',
        protected int $status = 400,
        protected ?string $errorCode = null,
        protected array $errors = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);

        $this->errorCode ??= ErrorCode::BUSINESS_ERROR->code();
    }

    public static function make(string $message, int $status = 400, ?string $code = null, array $errors = []): static
    {
        return new static($message, $status, $code, $errors);
    }

    public function status(): int
    {
        return $this->status;
    }

    public function errorCode(): string
    {
        return $this->errorCode;
    }

    /** @return array<string, array<int, string>> */
    public function errors(): array
    {
        return $this->errors;
    }
}
