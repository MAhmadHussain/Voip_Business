<?php

namespace App\Containers\AppSection\Authentication\Actions\EmailVerification;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\URL;

final class GenerateUrlAction extends ParentAction
{
    public function __invoke(User $notifiable): string
    {
        $expireMinutes = config()->integer('auth.verification.expire', 60);

        // Use API URL as root so the magic link points to the API (e.g. when sent from queue)
        $rootUrl = rtrim(config('apiato.api.url', config('app.url')), '/');
        URL::forceRootUrl($rootUrl);

        $verificationUrl = URL::temporarySignedRoute(
            'api.verification.verify',
            Date::now()->addMinutes($expireMinutes),
            [
                'id' => $notifiable->getHashedKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ],
        );

        URL::forceRootUrl(null);

        return $verificationUrl;
    }
}
