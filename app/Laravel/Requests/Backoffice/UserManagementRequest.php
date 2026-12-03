<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;

class UserManagementRequest extends RequestManager
{
    public function rules()
    {
        $emailRule = Rule::unique('user', 'email');
        if ($id = $this->route('id')) {
            $emailRule->ignore($id);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', $emailRule],
            'password' => $this->route()->getActionMethod() === 'store'
                ? 'required|string|min:8|confirmed'
                : 'nullable|string|min:8|confirmed',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password does not match.',
        ];
    }
}
