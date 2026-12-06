<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: ['paytr/callback']);
        $middleware->web(append: [\App\Http\Middleware\SecurityHeaders::class]);

        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('uye', 'uye/*')
            ? route('member.login')
            : route('filament.admin.auth.login'));

        $middleware->redirectUsersTo(fn (Request $request) => $request->is('uye', 'uye/*')
            ? route('member.dashboard')
            : '/yonetim');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
