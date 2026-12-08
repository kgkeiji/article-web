<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminManagementRequest extends RequestManager
{
    protected function prepareForValidation()
    {
        if ($this->has('name')) {
            $this->merge([
                'name' => strtoupper((string) $this->input('name')),
            ]);
        }

        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function rules()
    {
        $isCreating = $this->route('id') === null;

        return [
            'name' => 'required|string|min:2|max:255',
            'email' => [
                'required',
                'string',
                'max:255',
                'email',
                Rule::unique(Admin::class, 'email')->ignore((int) $this->route('id')),
            ],
            'password' => [
                $isCreating ? 'required' : 'nullable',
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
            'email.max' => 'Please provide a valid email address.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.string' => 'Password must be text.',
            'password.max' => 'Password must not exceed 255 characters.',
            'password.letters' => 'Password must contain at least one letter.',
            'password.numbers' => 'Password must contain at least one number.',
            'password.confirmed' => 'Password does not match.',
        ];
    }
}
