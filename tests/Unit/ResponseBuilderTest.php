<?php

use Company\ApiKit\Responses\ResponseBuilder;

it('builds a minimal success envelope', function () {
    $response = ResponseBuilder::make()
        ->success()
        ->message('Data berhasil diambil')
        ->data(['id' => 1])
        ->toResponse();

    expect($response->getStatusCode())->toBe(200)
        ->and($response->getData(true))->toBe([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data'    => ['id' => 1],
        ]);
});

it('omits empty optional keys', function () {
    $payload = ResponseBuilder::make()->failed()->message('Unauthorized')->toArray();

    expect($payload)->toBe(['success' => false, 'message' => 'Unauthorized'])
        ->and($payload)->not->toHaveKeys(['data', 'errors', 'meta', 'links', 'code']);
});

it('honours custom envelope keys from config', function () {
    $payload = ResponseBuilder::make(['keys' => ['success' => 'ok', 'message' => 'msg']])
        ->success()
        ->message('hi')
        ->toArray();

    expect($payload)->toBe(['ok' => true, 'msg' => 'hi']);
});
