<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Authentication\Actions\Api\WebClient\IssueTokenAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\LoginRequest;
use App\Containers\AppSection\Authentication\UI\API\Transformers\PasswordTokenTransformer;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use League\OAuth2\Server\Exception\OAuthServerException;
use Throwable;

final class ApiLoginController extends ApiController
{
    public function __invoke(LoginRequest $request, IssueTokenAction $action): JsonResponse
    {
        $email = $request->input('email');
        $user = User::query()
            ->whereRaw('lower(email) = lower(?)', [$email])
            ->first();

        if ($user && !$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Please verify your email address before signing in.',
            ], 403);
        }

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
