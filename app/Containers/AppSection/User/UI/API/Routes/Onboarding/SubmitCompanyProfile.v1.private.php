<?php

/**
 * @apiGroup           User
 * @apiName            SubmitCompanyProfile
 * @api                {post} /v1/onboarding/company Submit company profile
 * @apiDescription     Submit onboarding profile for account_type company. Requires auth.
 * @apiVersion         1.0.0
 * @apiPermission      Authenticated
 * @apiHeader          {String} accept=application/json
 * @apiHeader          {String} authorization=Bearer
 * @apiBody            {String} company_name
 * @apiBody            {String} [registration_number]
 * @apiBody            {String} [tax_id]
 * @apiBody            {String} country ISO 2-char
 * @apiBody            {String} contact_person
 * @apiBody            {String} contact_phone
 * @apiBody            {String} [contact_email]
 * @apiBody            {Number} [estimated_monthly_minutes]
 */

use App\Containers\AppSection\User\UI\API\Controllers\Onboarding\SubmitCompanyProfileController;
use Illuminate\Support\Facades\Route;

Route::post('onboarding/company', SubmitCompanyProfileController::class)
    ->middleware(['auth:api']);
