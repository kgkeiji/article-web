<?php

namespace App\Laravel\Requests\Api\Backoffice;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class UserManagementRequest extends ApiRequestManager
{
    public function rules()
    {
        $email = Rule::unique('user', 'email');
        $id = $this->route('id');

        if ($id) {
            $email->ignore($id);
        }

        $passwordRule = $this->route()->getActionMethod() === 'store'
            ? 'required|string|min:8|confirmed'
            : 'nullable|string|min:8|confirmed';

        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', $email],
            'password' => $passwordRule,
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be text.',
            'name.max' => 'Name must not be longer than 255 characters.',

            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.unique' => 'This email is already taken.',

            'password.required' => 'Password is required.',
            'password.string' => 'Password must be text.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
