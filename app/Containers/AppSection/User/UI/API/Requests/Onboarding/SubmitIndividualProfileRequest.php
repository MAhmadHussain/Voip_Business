<?php

namespace App\Containers\AppSection\User\UI\API\Requests\Onboarding;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class SubmitIndividualProfileRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'phone' => ['required', 'string', 'max:50'],
            'country' => ['required', 'string', 'size:2'],
            'address' => ['required', 'string', 'max:1000'],
        ];
    }

    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->account_type === 'individual';
    }
}
