<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class MessageRequest extends ApiRequestManager
{
    public function rules(): array
    {

        return [
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'min:2', 'max:50'],
            'message' => ['required', 'string', 'min:2', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Name is required.',
            'name.min'        => 'Name must be at least :min characters.',
            'name.max'        => 'Name must not exceed :max characters.',

            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please provide a valid email address.',

            'subject.required'   => 'Subject is required.',
            'subject.min'        => 'Subject must be at least :min characters.',
            'subject.max'        => 'Subject must not exceed :max characters.',

            'message.required'   => 'Message is required.',
            'message.min'        => 'Message must be at least :min characters.',
            'message.max'        => 'Message must not exceed :max characters.',
        ];
    }
}
