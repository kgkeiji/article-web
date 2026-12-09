<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;

class AccountUpdateRequest extends RequestManager
{
    protected function prepareForValidation()
    {
        if ($this->has('name')) {
            $this->merge([
                'name' => strtoupper((string)$this->input('name')),
            ]);
        }
    }

    public function rules()
    {
        $id = $this->route('id') ?? auth('admin')->id();
        return [
            'name' => 'required|string|between:2,255',
            'email' => [
                'required',
                'email',
                Rule::unique('admin', 'email')->ignore($id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password does not match.',
        ];
    }
}
