<?php

/**
 * @apiGroup           Authentication
 * @apiName            ApiEmailVerify
 * @api                {get} /v1/email/verify/:id/:hash Verify Email (magic link)
 * @apiDescription     Verify email via signed magic link. No auth required.
 * @apiVersion         1.0.0
 * @apiPermission      none
 */

use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiEmailVerification\VerifyController as ApiEmailVerifyController;
use Illuminate\Support\Facades\Route;

Route::get('email/verify/{id}/{hash}', ApiEmailVerifyController::class)
    ->middleware(['signed'])
    ->name('api.verification.verify');
