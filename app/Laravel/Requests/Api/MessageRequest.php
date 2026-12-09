<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class MessageRequest extends ApiRequestManager
{
    public function rules(): array
    {

        return [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}\p{M}\s\'.-]+$/u'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email:rfc'],
            'subject' => ['bail', 'required', 'string', 'min:3', 'max:150'],
            'message' => ['bail', 'required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least :min characters.',
            'name.max' => 'Name must not exceed :max characters.',
            'name.regex' => 'Name may only contain letters, spaces, apostrophes, hyphens, and periods.',

            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email address must not exceed :max characters.',

            'subject.required' => 'Subject is required.',
            'subject.min' => 'Subject must be at least :min characters.',
            'subject.max' => 'Subject must not exceed :max characters.',

            'message.required' => 'Message is required.',
            'message.min' => 'Message must be at least :min characters.',
            'message.max' => 'Message must not exceed :max characters.',
        ];
    }
}
