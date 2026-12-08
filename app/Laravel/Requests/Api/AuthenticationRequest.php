<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class AuthenticationRequest extends ApiRequestManager
{
    protected function prepareForValidation()
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function rules()
    {
        return [
            'email'    => ['bail', 'required', 'string', 'max:255', 'email:rfc'],
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Email address is required.',
            'email.string'      => 'Email address must be text.',
            'email.max'         => 'Please provide a valid email address.',
            'email.email'       => 'Please provide a valid email address.',

            'password.required' => 'Password is required.',
            'password.string'   => 'Password must be text.',
            'password.max'      => 'Password must not exceed 255 characters.',
        ];
    }
}
