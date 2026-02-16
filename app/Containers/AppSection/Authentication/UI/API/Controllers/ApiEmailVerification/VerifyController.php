<?php

namespace App\Containers\AppSection\Authentication\UI\API\Controllers\ApiEmailVerification;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Authentication\Actions\EmailVerification\VerifyAction;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class VerifyController extends ApiController
{
    public function __invoke(Request $request, VerifyAction $action): JsonResponse
    {
        $id = $request->route('id');
        $hash = (string) $request->route('hash');

        $decoded = hashids()->decode($id);
        if (empty($decoded)) {
            return response()->json(['message' => 'Invalid verification link.'], 400);
        }

        $user = User::find($decoded);
        if (!$user) {
            return response()->json(['message' => 'Invalid verification link.'], 400);
        }

        if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return response()->json(['message' => 'Invalid verification link.'], 400);
        }

        $action->run($user);

        return Response::ok([
            'message' => 'Email verified successfully.',
        ]);
    }
}
