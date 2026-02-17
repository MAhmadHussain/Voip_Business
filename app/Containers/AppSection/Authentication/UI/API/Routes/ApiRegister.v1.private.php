<?php

/**
 * @apiGroup           Authentication
 * @apiName            ApiRegister
 * @api                {post} /v1/register Register
 * @apiDescription     Register a new user (individual or company). Sends verification email.
 * @apiVersion         1.0.0
 * @apiPermission      none
 * @apiHeader          {String} accept=application/json
 * @apiBody            {String} account_type individual|company
 * @apiBody            {String} email
 * @apiBody            {String} password
 * @apiBody            {String} password_confirmation
 */

use App\Containers\AppSection\Authentication\UI\API\Controllers\ApiRegisterController;
use Illuminate\Support\Facades\Route;

Route::post('register', ApiRegisterController::class)
    ->middleware(['throttle:5,1']);
