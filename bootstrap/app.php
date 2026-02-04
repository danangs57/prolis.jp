<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\UserAuth;
use App\Http\Middleware\RefreshAdminActivity;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('api')
                ->prefix('webhooks')
                ->name('webhooks.');
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin_auth' => AdminAuth::class,
            'user_auth' => UserAuth::class,
            'refresh_admin_activity' => RefreshAdminActivity::class,
        ]);
    })
    // CSRF除外
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            '/mail-return',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() === 419) {
                return redirect()->back()->with([
                    'error' => 'セッションの有効期限が切れました。もう一度お試しください。',
                ]);
            }
            if ($response->getStatusCode() === 500) {
                if (env('APP_ENV') == 'local') {
                    return $response;
                }

                return redirect()->back()->with([
                    'error' => '不明なエラーが発生しました。',
                ]);
            }
            return $response;
        });
    })->create();
