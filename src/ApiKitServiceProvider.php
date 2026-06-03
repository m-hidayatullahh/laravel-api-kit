<?php

namespace Company\ApiKit;

use Company\ApiKit\Contracts\ResponseFactory as ResponseFactoryContract;
use Company\ApiKit\Exceptions\ExceptionRenderer;
use Company\ApiKit\Responses\ApiResponseFactory;
use Illuminate\Support\ServiceProvider;

class ApiKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/api-kit.php', 'api-kit');

        $this->app->singleton(ResponseFactoryContract::class, function ($app) {
            return new ApiResponseFactory($app['config']->get('api-kit', []));
        });

        // Facade accessor.
        $this->app->alias(ResponseFactoryContract::class, 'api-kit.response');

        $this->app->singleton(ExceptionRenderer::class, function ($app) {
            return new ExceptionRenderer(
                $app->make(ResponseFactoryContract::class),
                $app['config']->get('api-kit', []),
            );
        });
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../lang', 'api-kit');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/api-kit.php' => $this->app->configPath('api-kit.php'),
            ], 'api-kit-config');

            $this->publishes([
                __DIR__ . '/../lang' => $this->app->langPath('vendor/api-kit'),
            ], 'api-kit-lang');
        }
    }
}
