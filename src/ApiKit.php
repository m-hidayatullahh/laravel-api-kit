<?php

namespace Company\ApiKit;

use Company\ApiKit\Exceptions\ExceptionRenderer;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Throwable;

/**
 * Convenience entrypoint. In Laravel 11 call ApiKit::handleExceptions($exceptions)
 * inside bootstrap/app.php -> withExceptions().
 */
class ApiKit
{
    public static function handleExceptions(Exceptions $exceptions): void
    {
        $exceptions->render(function (Throwable $e, Request $request) {
            $renderer = app(ExceptionRenderer::class);

            return $renderer->shouldHandle($request)
                ? $renderer->render($e, $request)
                : null;
        });
    }
}
