<?php

/**
 * @apiGroup           Authentication
 * @apiName            ApiLogin
 * @api                {post} /v1/login Login
 * @apiDescription     Login with email and password. Returns tokens. Requires verified email.
 * @apiVersion         1.0.0
 * @apiPermission      none
 * @apiHeader          {String} accept=application/json
 * @apiBody            {String} email
 * @apiBody            {String} password
 */

use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiLoginController;
use Illuminate\Support\Facades\Route;

Route::post('login', ApiLoginController::class)
    ->middleware(['throttle:5,1']);
