<?php

namespace App\Containers\AppSection\User\Actions;

use App\Containers\AppSection\User\Models\CompanyProfile;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;

final class SubmitCompanyProfileAction extends ParentAction
{
    public function run(User $user, array $data): CompanyProfile
    {
        if ($user->companyProfile()->exists()) {
            throw new \InvalidArgumentException('Company profile already submitted.');
        }

        $profile = $user->companyProfile()->create($data);
        $user->update(['status' => 'under_review']);

        return $profile;
    }
}
