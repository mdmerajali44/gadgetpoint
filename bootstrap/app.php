<?php

use App\Http\Middleware\ProductAccessMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Guest Redirect
        |--------------------------------------------------------------------------
        | লগইন না করে protected admin page-এ গেলে login page-এ পাঠাবে।
        */

        $middleware->redirectGuestsTo(function () {
            return route('login');
        });

        /*
        |--------------------------------------------------------------------------
        | Authenticated User Redirect
        |--------------------------------------------------------------------------
        | Login করা admin আবার login page-এ গেলে dashboard-এ পাঠাবে।
        */

        $middleware->redirectUsersTo(function () {
            return route('admin.dashboard');
        });

        /*
        |--------------------------------------------------------------------------
        | Middleware Aliases
        |--------------------------------------------------------------------------
        |
        | superadmin
        | শুধু Super Admin-এর জন্য।
        |
        | product.access
        | Admin এবং Super Admin Product page ব্যবহার করতে পারবে।
        | Manager প্রবেশ করতে পারবে না।
        |
        */

        $middleware->alias([
            'superadmin' => SuperAdminMiddleware::class,
            'product.access' => ProductAccessMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();