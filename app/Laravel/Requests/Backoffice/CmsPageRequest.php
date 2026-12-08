<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;

class CmsPageRequest extends RequestManager
{
    public function rules()
    {
        return [
            'title' => ['required', 'array'],
            'title.*' => ['required', 'string', 'min:3', 'max:255'],
            'answer' => ['required', 'array'],
            'answer.*' => ['required', 'string', 'min:20', 'max:255'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title is required.',
            'title.*.required' => 'The title is required.',
            'title.*.string' => 'The title must be a valid text.',
            'title.*.min' => 'The title must be at least :min characters.',
            'title.*.max' => 'The title may not be greater than :max characters.',

            'answer.required' => 'The content is required.',
            'answer.*.required' => 'The content is required.',
            'answer.*.string' => 'The content must be a valid text.',
            'answer.*.min' => 'The content must be at least :min characters.',
            'answer.*.max' => 'The content may not be greater than :max characters.',
        ];
    }
}
