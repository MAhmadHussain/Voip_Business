<?php

namespace App\Containers\AppSection\Authentication\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rules\Password;

final class ApiRegisterRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [
            'account_type' => ['required', 'string', 'in:individual,company'],
            'email' => ['required', 'string', 'email:rfc,strict', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                'max:255',
                Password::default(),
            ],
            'password_confirmation' => ['required', 'string'],
        ];
    }
}
