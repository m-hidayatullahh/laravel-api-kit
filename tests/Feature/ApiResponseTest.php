<?php

use Company\ApiKit\Facades\ApiResponse;
use Illuminate\Pagination\LengthAwarePaginator;

it('returns a success response with default localized message', function () {
    $data = ApiResponse::success(['id' => 1])->getData(true);

    expect($data['success'])->toBeTrue()
        ->and($data['message'])->toBe('Data berhasil diambil')
        ->and($data['data'])->toBe(['id' => 1]);
});

it('returns a validation response', function () {
    $response = ApiResponse::validation(
        ['email' => ['Email wajib diisi']],
        'Validation failed',
    );
    $data = $response->getData(true);

    expect($response->getStatusCode())->toBe(422)
        ->and($data['success'])->toBeFalse()
        ->and($data['message'])->toBe('Validation failed')
        ->and($data['errors']['email'][0])->toBe('Email wajib diisi');
});

it('returns unauthorized / forbidden / not found with correct statuses', function () {
    expect(ApiResponse::unauthorized()->getStatusCode())->toBe(401)
        ->and(ApiResponse::forbidden()->getStatusCode())->toBe(403)
        ->and(ApiResponse::notFound()->getStatusCode())->toBe(404);

    expect(ApiResponse::notFound()->getData(true))
        ->toBe(['success' => false, 'message' => 'Data tidak ditemukan']);
});

it('returns a server error response', function () {
    $response = ApiResponse::error(null, 500);

    expect($response->getStatusCode())->toBe(500)
        ->and($response->getData(true))
        ->toBe(['success' => false, 'message' => 'Terjadi kesalahan pada server']);
});

it('paginates with meta and links', function () {
    $paginator = new LengthAwarePaginator(
        items: [['id' => 1], ['id' => 2]],
        total: 10,
        perPage: 2,
        currentPage: 1,
        options: ['path' => 'http://localhost/api/users'],
    );

    $data = ApiResponse::paginate($paginator)->getData(true);

    expect($data['success'])->toBeTrue()
        ->and($data['data'])->toHaveCount(2)
        ->and($data['meta'])->toMatchArray([
            'current_page' => 1,
            'per_page'     => 2,
            'total'        => 10,
            'last_page'    => 5,
        ])
        ->and($data['links'])->toHaveKeys(['first', 'last', 'prev', 'next']);
});
