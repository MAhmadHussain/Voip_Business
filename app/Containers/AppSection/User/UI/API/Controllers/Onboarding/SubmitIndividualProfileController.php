<?php

namespace App\Containers\AppSection\User\UI\API\Controllers\Onboarding;

use App\Containers\AppSection\User\Actions\SubmitIndividualProfileAction;
use App\Containers\AppSection\User\UI\API\Requests\Onboarding\SubmitIndividualProfileRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class SubmitIndividualProfileController extends ApiController
{
    public function __invoke(SubmitIndividualProfileRequest $request, SubmitIndividualProfileAction $action): JsonResponse
    {
        try {
            $action->run($request->user(), $request->validated());
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['profile' => [$e->getMessage()]]);
        }

        return response()->json(['message' => 'Profile submitted successfully.'], 200);
    }
}
