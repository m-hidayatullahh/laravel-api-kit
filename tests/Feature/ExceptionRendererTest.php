<?php

use Company\ApiKit\Exceptions\BusinessException;
use Company\ApiKit\Exceptions\ExceptionRenderer;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->renderer = app(ExceptionRenderer::class);
    $this->request = Request::create('/api/anything', 'GET');
    $this->request->headers->set('Accept', 'application/json');
});

it('maps a BusinessException to a standardized error', function () {
    $response = $this->renderer->render(
        new BusinessException('Saldo tidak mencukupi', status: 422),
        $this->request,
    );

    expect($response->getStatusCode())->toBe(422)
        ->and($response->getData(true)['message'])->toBe('Saldo tidak mencukupi');
});

it('maps a ValidationException to a 422 with errors', function () {
    $exception = ValidationException::withMessages([
        'email' => ['Email wajib diisi'],
    ]);

    $data = $this->renderer->render($exception, $this->request)->getData(true);

    expect($data['success'])->toBeFalse()
        ->and($data['errors']['email'][0])->toBe('Email wajib diisi');
});

it('maps an unexpected throwable to a 500 without leaking details', function () {
    config()->set('app.debug', false);

    $data = $this->renderer->render(new RuntimeException('db down'), $this->request)->getData(true);

    expect($data)->toBe(['success' => false, 'message' => 'Terjadi kesalahan pada server']);
});

it('does not handle non-API web requests', function () {
    $webRequest = Request::create('/dashboard', 'GET');

    expect($this->renderer->shouldHandle($webRequest))->toBeFalse();
});
