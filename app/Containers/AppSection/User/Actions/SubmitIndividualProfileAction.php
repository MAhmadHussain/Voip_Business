<?php

namespace App\Containers\AppSection\User\Actions;

use App\Containers\AppSection\User\Models\IndividualProfile;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;

final class SubmitIndividualProfileAction extends ParentAction
{
    public function run(User $user, array $data): IndividualProfile
    {
        if ($user->individualProfile()->exists()) {
            throw new \InvalidArgumentException('Individual profile already submitted.');
        }

        $profile = $user->individualProfile()->create($data);
        $user->update(['status' => 'under_review']);

        return $profile;
    }
}
