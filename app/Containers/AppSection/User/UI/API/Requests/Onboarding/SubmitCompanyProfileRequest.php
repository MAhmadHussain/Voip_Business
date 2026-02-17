<?php

namespace App\Containers\AppSection\User\UI\API\Requests\Onboarding;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class SubmitCompanyProfileRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'size:2'],
            'contact_person' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_email' => ['required', 'string', 'email', 'max:255'],
            'estimated_monthly_minutes' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->account_type === 'company';
    }
}
