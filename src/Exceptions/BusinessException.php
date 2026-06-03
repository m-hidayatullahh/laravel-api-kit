<?php

namespace Company\ApiKit\Exceptions;

use Company\ApiKit\Support\ErrorCode;

/**
 * Domain/business-rule violation. Defaults to 422 since the request was
 * well-formed but cannot be fulfilled (e.g. "insufficient balance").
 */
class BusinessException extends ApiException
{
    public function __construct(string $message, ?string $code = null, int $status = 422, array $errors = [])
    {
        parent::__construct($message, $status, $code ?? ErrorCode::BUSINESS_ERROR->code(), $errors);
    }
}
