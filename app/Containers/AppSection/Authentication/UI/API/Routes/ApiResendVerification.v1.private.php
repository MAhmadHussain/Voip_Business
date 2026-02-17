<?php

/**
 * @apiGroup           Authentication
 * @apiName            ApiResendVerification
 * @api                {post} /v1/email/verification/resend Resend verification email
 * @apiDescription     Request a new verification email (e.g. when link expired). No auth required.
 * @apiVersion         1.0.0
 * @apiPermission      none
 * @apiHeader          {String} accept=application/json
 * @apiBody            {String} email
 */

use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiEmailVerification\ResendVerificationController as ApiResendVerificationController;
use Illuminate\Support\Facades\Route;

Route::post('email/verification/resend', ApiResendVerificationController::class)
    ->middleware(['throttle:3,15']);
