<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\XSS;
use App\Http\Middleware\IsLogin;
use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\LogRequestInfo;
use App\Http\Middleware\ExtendAccessTokenExpiration;
use App\Http\Middleware\LanguageManager;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\TwoFactorAuth;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->namespace('App\\Http\\Controllers');
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'securityheader' => AddSecurityHeaders::class,
            'userlog' => LogRequestInfo::class,
            'islogin' => IsLogin::class,
            'role' => RoleMiddleware::class,
            'language' => LanguageManager::class,
            'xss' => XSS::class,
            'twofa' => TwoFactorAuth::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
       
        $middleware->appendToGroup('extendAccessTokenExpiration', [
            ExtendAccessTokenExpiration::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
