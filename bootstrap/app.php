<?php

use App\Console\Commands\CreateFirstAdmin;
use App\Http\Middleware\FeatureFlagEnabled;
use App\Http\Middleware\RequireStaffTotp;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([CreateFirstAdmin::class])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'feature-flag' => FeatureFlagEnabled::class,
            'staff.totp' => RequireStaffTotp::class,
        ]);
        $middleware->web(append: [SecurityHeaders::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
