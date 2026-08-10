<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BeforeAfterMiddleware;
use App\Http\Middleware\BrokerMiddleware;
use App\Http\Middleware\BuyerMiddleware;
use App\Http\Middleware\DriverMiddleware;
use App\Http\Middleware\FarmerMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'BeforeAfterMiddleware' => BeforeAfterMiddleware::class,
            'FarmerMiddleware'      => FarmerMiddleware::class,
            'BrokerMiddleware'      => BrokerMiddleware::class,
            'BuyerMiddleware'       => BuyerMiddleware::class,
            'DriverMiddleware'       => DriverMiddleware::class,
            'AdminMiddleware'       => AdminMiddleware::class
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
