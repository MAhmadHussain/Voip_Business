<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Authentication\Actions\RegisterUserAction;
use App\Containers\AppSection\Authentication\UI\API\Requests\ApiRegisterRequest;
use App\Containers\AppSection\User\UI\API\Transformers\UserTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

final class ApiRegisterController extends ApiController
{
    public function __invoke(ApiRegisterRequest $request, RegisterUserAction $action): JsonResponse
    {
        $data = array_merge(
            $request->sanitize([
                'account_type',
                'email',
                'password',
            ]),
            [
                'signup_ip' => $request->ip(),
                'signup_ip_country' => $this->resolveCountryFromIp($request->ip()),
            ]
        );

        $user = $action->transactionalRun($data);

        return Response::create($user, UserTransformer::class)->created();
    }

    private function resolveCountryFromIp(?string $ip): ?string
    {
        if (empty($ip) || $this->isPrivateOrLocalIp($ip)) {
            return null;
        }

        $response = Http::timeout(2)
            ->get("https://ipapi.co/{$ip}/country_code/");

        if ($response->successful()) {
            $code = trim($response->body());
            return strlen($code) === 2 ? strtoupper($code) : null;
        }

        return null;
    }

    private function isPrivateOrLocalIp(string $ip): bool
    {
        return !filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );
    }
}
