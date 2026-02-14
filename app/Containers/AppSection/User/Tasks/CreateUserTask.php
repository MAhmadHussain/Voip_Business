<?php

namespace App\Containers\AppSection\User\Tasks;

use App\Containers\AppSection\User\Data\Repositories\UserRepository;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class CreateUserTask extends ParentTask
{
    public function __construct(
        private readonly UserRepository $repository,
    ) {
    }

    public function run(array $data): User
    {
        tap(validator(
            [
                'email' => strtolower($data['email']),
            ],
            [
                'email' => ['unique:users,email'],
            ],
        ))->validate();

        $user = $this->repository->create($data);
        $user->refresh(); // Load DB defaults (e.g. status, kyc_status) into the model

        return $user;
    }
}
