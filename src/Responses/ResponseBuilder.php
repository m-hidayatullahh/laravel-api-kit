<?php

namespace Company\ApiKit\Responses;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Http\JsonResponse;
use JsonSerializable;

/**
 * Low-level, fluent assembler for the standardized envelope. Knows nothing
 * about HTTP semantics or error codes — it only shapes and emits JSON. Keeping
 * this thin makes the envelope format the single source of truth.
 */
class ResponseBuilder
{
    private bool $success = true;
    private mixed $data = null;
    private bool $hasData = false;
    private ?string $message = null;
    private array $errors = [];
    private ?string $code = null;
    private array $meta = [];
    private array $links = [];
    private int $status = 200;
    private array $headers = [];

    public function __construct(private readonly array $config = [])
    {
    }

    public static function make(array $config = []): self
    {
        return new self($config);
    }

    public function success(bool $success = true): self
    {
        $this->success = $success;

        return $this;
    }

    public function failed(): self
    {
        return $this->success(false);
    }

    public function data(mixed $data): self
    {
        $this->data = $this->normalize($data);
        $this->hasData = true;

        return $this;
    }

    public function message(?string $message): self
    {
        $this->message = $message;

        return $this;
    }

    public function errors(array $errors): self
    {
        $this->errors = $errors;

        return $this;
    }

    public function code(?string $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function meta(array $meta): self
    {
        $this->meta = array_merge($this->meta, $meta);

        return $this;
    }

    public function links(array $links): self
    {
        $this->links = array_merge($this->links, $links);

        return $this;
    }

    public function status(int $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function headers(array $headers): self
    {
        $this->headers = array_merge($this->headers, $headers);

        return $this;
    }

    public function toArray(): array
    {
        $keys = $this->config['keys'] ?? [];
        $k = fn (string $name, string $default) => $keys[$name] ?? $default;

        $payload = [
            $k('success', 'success') => $this->success,
            $k('message', 'message') => $this->message,
        ];

        if (($this->config['include_code'] ?? false) && $this->code !== null) {
            $payload[$k('code', 'code')] = $this->code;
        }

        if ($this->hasData) {
            $payload[$k('data', 'data')] = $this->data;
        }

        if ($this->errors !== []) {
            $payload[$k('errors', 'errors')] = $this->errors;
        }

        if ($this->meta !== []) {
            $payload[$k('meta', 'meta')] = $this->meta;
        }

        if ($this->links !== []) {
            $payload[$k('links', 'links')] = $this->links;
        }

        return $payload;
    }

    public function toResponse(): JsonResponse
    {
        return new JsonResponse($this->toArray(), $this->status, $this->headers);
    }

    private function normalize(mixed $data): mixed
    {
        return match (true) {
            $data instanceof Arrayable        => $data->toArray(),
            $data instanceof Jsonable         => json_decode($data->toJson(), true),
            $data instanceof JsonSerializable  => $data->jsonSerialize(),
            default                            => $data,
        };
    }
}
