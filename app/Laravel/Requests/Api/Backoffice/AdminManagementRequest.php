<?php

namespace App\Laravel\Requests\Api\Backoffice;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminManagementRequest extends ApiRequestManager
{
    public function rules()
    {
        $isCreating = $this->route()->getActionMethod() === 'store';

        return [
            'name' => ['required', 'string', 'min:8', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admin', 'email')->ignore($this->route('id')),
            ],
            'password' => [
                $isCreating ? 'required' : 'nullable',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be text.',
            'name.min' => 'Name must be at least 8 characters.',
            'name.max' => 'Name must not be longer than 255 characters.',

            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.max' => 'Email must not be longer than 255 characters.',
            'email.unique' => 'This email is already taken.',

            'password.required' => 'Password is required.',
            'password.string' => 'Password must be text.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
