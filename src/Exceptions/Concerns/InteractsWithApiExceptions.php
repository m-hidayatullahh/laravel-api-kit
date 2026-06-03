<?php

namespace Company\ApiKit\Exceptions\Concerns;

use Company\ApiKit\Exceptions\ExceptionRenderer;
use Illuminate\Http\Request;
use Throwable;

/**
 * Laravel 10: add this trait to App\Exceptions\Handler and call
 * $this->renderApiExceptions() inside the existing register() method.
 */
trait InteractsWithApiExceptions
{
    protected function renderApiExceptions(): void
    {
        $this->renderable(function (Throwable $e, Request $request) {
            $renderer = app(ExceptionRenderer::class);

            return $renderer->shouldHandle($request)
                ? $renderer->render($e, $request)
                : null;
        });
    }
}
