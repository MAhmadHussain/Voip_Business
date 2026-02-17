<?php

namespace App\Containers\AppSection\Authentication\Actions\EmailVerification;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ResendVerificationAction extends ParentAction
{
    public function run(string $email): void
    {
        $user = User::query()
            ->whereRaw('lower(email) = lower(?)', [$email])
            ->first();

        if ($user && !$user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }
    }
}
