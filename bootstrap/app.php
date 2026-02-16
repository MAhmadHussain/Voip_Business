<?php

use Apiato\Foundation\Apiato;
use Apiato\Http\Middleware\ProcessETag;
use Apiato\Http\Middleware\ValidateJsonContent;
use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiEmailVerification\VerifyController as ApiEmailVerifyController;
use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiLoginController;
use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiRegisterController;
use App\Containers\AppSection\Authentication\UI\API\Controllers\RevokeTokenController;
use App\Containers\AppSection\Authentication\UI\WEB\Controllers\HomePageController;
use App\Containers\AppSection\Authentication\UI\WEB\Controllers\LoginController;
use App\Ship\Middleware\ValidateAppId;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$basePath = dirname(__DIR__);
$apiato = Apiato::configure(basePath: $basePath)->create();

return Application::configure(basePath: $basePath)
    ->withProviders($apiato->providers())
    ->withEvents($apiato->events())
    ->withRouting(
        web: $apiato->webRoutes(),
        channels: __DIR__ . '/../app/Ship/Broadcasting/channels.php',
        health: '/up',
        then: function () use ($apiato): void {
            $apiato->registerApiRoutes();
            Route::prefix('api')
                ->middleware(['api', 'throttle:5,1'])
                ->post('login', ApiLoginController::class)
                ->name('api.login');
            Route::prefix('api')
                ->middleware(['api', 'throttle:5,1'])
                ->post('register', ApiRegisterController::class)
                ->name('api.register');
            Route::prefix('api')
                ->middleware(['api', 'auth:api'])
                ->post('logout', RevokeTokenController::class)
                ->name('api.logout');
            Route::get('api/email/verify/{id}/{hash}', ApiEmailVerifyController::class)
                ->middleware(['api', 'signed'])
                ->name('api.verification.verify');
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->use([
            ValidateAppId::class,
        ]);
        $middleware->api(append: [
            ValidateJsonContent::class,
            ProcessETag::class,
        ]);
        $middleware->redirectUsersTo(static function (Request $request): string {
            return action(HomePageController::class);
        });
        $middleware->redirectGuestsTo(static function (Request $request): string {
            return action([LoginController::class, 'showForm']);
        });
    })
    ->withCommands($apiato->commands())
    ->withExceptions(static function (Exceptions $exceptions) {})
    ->create();
