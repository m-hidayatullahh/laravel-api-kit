<?php

namespace Company\ApiKit\Exceptions;

use Company\ApiKit\Contracts\ResponseFactory;
use Company\ApiKit\Support\ErrorCode;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Throwable;

/**
 * Single place that translates ANY throwable into the standardized envelope.
 * Wired into both Laravel 10 (Handler trait) and Laravel 11 (bootstrap/app.php)
 * via the same renderer so behavior is identical across versions.
 */
class ExceptionRenderer
{
    public function __construct(
        private readonly ResponseFactory $responses,
        private readonly array $config = [],
    ) {
    }

    /**
     * Only intercept requests that are part of the API surface. HTML/web
     * requests fall through to the framework's default handling.
     */
    public function shouldHandle(Request $request): bool
    {
        return $request->expectsJson()
            || $request->is(trim((string) ($this->config['api_prefix'] ?? 'api'), '/') . '/*');
    }

    public function render(Throwable $e, Request $request): JsonResponse
    {
        $response = $this->resolve($e);

        if ($response->getStatusCode() >= 500) {
            $this->log($e, $response->getStatusCode());
        } elseif ($this->config['logging']['log_client_errors'] ?? false) {
            $this->log($e, $response->getStatusCode());
        }

        return $response;
    }

    private function resolve(Throwable $e): JsonResponse
    {
        return match (true) {
            $e instanceof ApiException          => $this->fromApiException($e),
            $e instanceof ValidationException   => $this->responses->validation($e->errors(), $e->getMessage()),
            $e instanceof AuthenticationException => $this->responses->unauthorized(),
            $e instanceof AuthorizationException  => $this->responses->forbidden(),
            $e instanceof ModelNotFoundException,
            $e instanceof RouteNotFoundException,
            $e instanceof NotFoundHttpException   => $this->responses->notFound(),
            $e instanceof HttpExceptionInterface  => $this->responses->error(
                $e->getMessage() !== '' ? $e->getMessage() : null,
                $e->getStatusCode(),
            ),
            default                               => $this->serverError($e),
        };
    }

    private function fromApiException(ApiException $e): JsonResponse
    {
        if ($e->errors() !== []) {
            return $this->responses->validation($e->errors(), $e->getMessage(), $e->status());
        }

        return $this->responses->error($e->getMessage(), $e->status(), $e->errorCode());
    }

    private function serverError(Throwable $e): JsonResponse
    {
        $extra = [];

        if ($this->debugEnabled()) {
            $extra = [
                'exception' => $e::class,
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ];
        }

        return $this->responses->error(
            message: null,
            status: 500,
            code: ErrorCode::SERVER_ERROR->code(),
            extra: $extra,
        );
    }

    private function debugEnabled(): bool
    {
        $debug = $this->config['debug'] ?? null;

        return $debug === null ? (bool) config('app.debug') : (bool) $debug;
    }

    private function log(Throwable $e, int $status): void
    {
        $logging = $this->config['logging'] ?? [];

        if (! ($logging['enabled'] ?? true)) {
            return;
        }

        $channel = $logging['channel'] ?: config('logging.default');

        Log::channel($channel)->log(
            $logging['level'] ?? 'error',
            $e->getMessage() !== '' ? $e->getMessage() : $e::class,
            [
                'exception' => $e::class,
                'status'    => $status,
                'trace'     => $e->getTraceAsString(),
            ],
        );
    }
}
