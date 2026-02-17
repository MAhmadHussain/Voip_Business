<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers\ApiEmailVerification;

use App\Containers\AppSection\Authentication\Actions\EmailVerification\ResendVerificationAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\ApiResendVerificationRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ResendVerificationController extends ApiController
{
    public function __invoke(ApiResendVerificationRequest $request, ResendVerificationAction $action): JsonResponse
    {
        $action->run($request->input('email'));

        return response()->json([
            'message' => 'If that email is registered and not yet verified, we have sent a new verification link.',
        ], 202);
    }
}
