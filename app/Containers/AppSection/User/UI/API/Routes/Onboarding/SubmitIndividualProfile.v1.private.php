<?php

/**
 * @apiGroup           User
 * @apiName            SubmitIndividualProfile
 * @api                {post} /v1/onboarding/individual Submit individual profile
 * @apiDescription     Submit onboarding profile for account_type individual. Requires auth.
 * @apiVersion         1.0.0
 * @apiPermission      Authenticated
 * @apiHeader          {String} accept=application/json
 * @apiHeader          {String} authorization=Bearer
 * @apiBody            {String} first_name
 * @apiBody            {String} last_name
 * @apiBody            {String} [date_of_birth] YYYY-MM-DD
 * @apiBody            {String} phone
 * @apiBody            {String} country ISO 2-char
 * @apiBody            {String} address
 */

use App\Containers\AppSection\User\UI\API\Controllers\Onboarding\SubmitIndividualProfileController;
use Illuminate\Support\Facades\Route;

Route::post('onboarding/individual', SubmitIndividualProfileController::class)
    ->middleware(['auth:api']);
