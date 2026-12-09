<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserAccountRequest extends RequestManager
{
    protected function prepareForValidation(): void
    {
        if (is_string($email = $this->input('email'))) {
            $this->merge(['email' => strtolower(trim($email))]);
        }
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'max:255',
                'email',
                Rule::unique(User::class, 'email')->ignore(auth('user')->id()),
            ],
            'password' => [
                'nullable',
                'string',
                Password::min(8)->max(255)->letters()->numbers(),
                'confirmed',
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.string' => 'Email address must be text.',
            'email.max' => 'Email address must not exceed 255 characters.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.string' => 'Password must be text.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.max' => 'Password must not exceed 255 characters.',
            'password.letters' => 'Password must contain at least one letter.',
            'password.numbers' => 'Password must contain at least one number.',
            'password.confirmed' => 'Password does not match.',
        ];
    }
}
