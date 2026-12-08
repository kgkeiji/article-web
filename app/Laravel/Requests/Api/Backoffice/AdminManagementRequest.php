<?php

namespace App\Laravel\Requests\Api\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminManagementRequest extends ApiRequestManager
{
    protected function prepareForValidation(): void
    {
        if (is_string($name = $this->input('name'))) {
            $this->merge(['name' => strtoupper($name)]);
        }

        if (is_string($email = $this->input('email'))) {
            $this->merge(['email' => strtolower($email)]);
        }
    }

    public function rules()
    {
        $isCreating = $this->route('id') === null;

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(Admin::class, 'email')->ignore((int) $this->route('id')),
            ],
            'password' => [
                $isCreating ? 'required' : 'nullable',
                Password::min(8)->max(255)->letters()->numbers(),
                'confirmed',
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be text.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name must not be longer than 255 characters.',

            'email.required' => 'Email is required.',
            'email.string' => 'Email must be text.',
            'email.email' => 'Email must be a valid email address.',
            'email.max' => 'Email must not be longer than 255 characters.',
            'email.unique' => 'This email is already taken.',

            'password.required' => 'Password is required.',
            'password.string' => 'Password must be text.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not be longer than 255 characters.',
            'password.letters' => 'Password must contain at least one letter.',
            'password.numbers' => 'Password must contain at least one number.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
