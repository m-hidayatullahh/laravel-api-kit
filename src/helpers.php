<?php

use Company\ApiKit\Contracts\ResponseFactory;

if (! function_exists('api_response')) {
    /**
     * Resolve the API response factory (handy in non-controller contexts such
     * as jobs, listeners, or closures where the facade is awkward).
     */
    function api_response(): ResponseFactory
    {
        return app(ResponseFactory::class);
    }
}
