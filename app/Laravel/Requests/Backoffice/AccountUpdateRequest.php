<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountUpdateRequest extends RequestManager
{
    protected function prepareForValidation(): void
    {
        if (is_string($email = $this->input('email'))) {
            $this->merge(['email' => strtolower(trim($email))]);
        }
    }

    public function rules()
    {
        $id = $this->route('id') ?? auth('admin')->id();

        return [
            'name' => 'required|string|between:2,255',
            'email' => [
                'required',
                'string',
                'max:255',
                'email',
                Rule::unique('admin', 'email')->ignore($id),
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
            'name.min' => 'Name must be at least 2 characters long.',
            'name.max' => 'Name must not exceed 255 characters.',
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
