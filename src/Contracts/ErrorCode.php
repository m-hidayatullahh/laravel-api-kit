<?php

namespace Company\ApiKit\Contracts;

/**
 * Implement this in your own enum to extend the default catalogue of error
 * codes per-project while keeping the same response shape.
 */
interface ErrorCode
{
    public function code(): string;

    public function httpStatus(): int;

    public function defaultMessage(): string;
}
