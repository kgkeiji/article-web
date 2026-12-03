<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class RegisterRequest extends ApiRequestManager
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        return [
            'name' => "required|between:2,100|regex:/^[A-Za-z0-9 \s]+$/",
            'email' => 'required|email:rfc,strict,dns,filter|unique_email:0',
            'password' => [
                'required',
                'between:6,20',
                'password_format',
                'confirmed',
            ],
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Field is required.',
            'regex' => 'Invalid data.',
            'name.between' => 'Firstname should be between 2 to 100 characters only.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'Email address already used.',
            'contact_number.phone' => 'Invalid contact number format.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.between' => 'Password should be between 6 to 20 characters',
            'password_format' => 'Password must be 6-20 characters long, contain at least one uppercase letter, and at least one special character.',
            'password.confirmed' => 'Password mismatch',
            'unique_phone' => 'Phone Number already used.',
            'unique_email' => 'Email address already used.',

        ];
    }
}
