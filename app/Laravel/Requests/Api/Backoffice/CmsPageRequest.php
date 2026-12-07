<?php

namespace App\Laravel\Requests\Api\Backoffice;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class CmsPageRequest extends ApiRequestManager
{
    public function rules()
    {
        $presence = $this->route('id') ? 'sometimes' : 'required';

        $rules = [
            'title'   => [$presence, 'string', 'min:3', 'max:255'],
            'content' => [$presence, 'string', 'min:20', 'max:255'],
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'The title is required.',
            'title.string'   => 'The title must be a valid text.',
            'title.min'      => 'The title must be at least :min characters.',
            'title.max'      => 'The title may not be greater than :max characters.',

            'content.required' => 'The content is required.',
            'content.string'   => 'The content must be a valid text.',
            'content.min'      => 'The content must be at least :min characters.',
            'content.max'      => 'The content may not be greater than :max characters.',
        ];
    }
}
