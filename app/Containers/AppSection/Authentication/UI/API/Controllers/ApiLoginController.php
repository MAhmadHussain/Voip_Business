<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Authentication\Actions\Api\WebClient\IssueTokenAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\LoginRequest;
use App\Containers\AppSection\Authentication\UI\API\Transformers\PasswordTokenTransformer;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use League\OAuth2\Server\Exception\OAuthServerException;
use Throwable;

final class ApiLoginController extends ApiController
{
    public function __invoke(LoginRequest $request, IssueTokenAction $action): JsonResponse
    {
        try {
            $result = $action->run(
                UserCredential::createFrom($request),
            );
        } catch (OAuthServerException|Throwable $e) {
            if (config('app.debug')) {
                Log::warning('Login failed', [
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                ]);
            }

            return response()->json(['message' => __('auth.failed')], 401);
        }

        return Response::create($result, PasswordTokenTransformer::class)->ok()
            ->withCookie($result->refreshToken->asCookie());
    }
}
