<?php

namespace Company\ApiKit\Pagination;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Converts a Laravel paginator into a flat { data, meta, links } structure
 * that is decoupled from Laravel's internal pagination JSON shape (which the
 * frontend should never depend on directly).
 */
class PaginationBuilder
{
    public function __construct(private readonly array $config = [])
    {
    }

    public function build(LengthAwarePaginator $paginator, ?callable $transformer = null): array
    {
        $items = array_map(function ($item) use ($transformer) {
            if ($transformer !== null) {
                return $transformer($item);
            }

            return $item instanceof Arrayable ? $item->toArray() : $item;
        }, $paginator->items());

        return [
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
                'from'         => $paginator->firstItem(),
                'to'           => $paginator->lastItem(),
            ],
            'links' => [
                'first' => $paginator->url(1),
                'last'  => $paginator->url($paginator->lastPage()),
                'prev'  => $paginator->previousPageUrl(),
                'next'  => $paginator->nextPageUrl(),
            ],
        ];
    }
}
