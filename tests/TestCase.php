<?php

namespace Company\ApiKit\Tests;

use Company\ApiKit\ApiKitServiceProvider;
use Company\ApiKit\Facades\ApiResponse;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ApiKitServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['ApiResponse' => ApiResponse::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.locale', 'id');
    }
}
