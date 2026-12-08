<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class ArticleRequest extends ApiRequestManager
{
    public function rules(): array
    {
        $presence = $this->input('article_data') ? 'sometimes' : 'required';

        return [
            'image'   => [$presence, 'image', 'mimes:jpeg,jpg,png', 'max:5000'],
            'name'   => [$presence, 'string', 'min:2', 'max:50', "regex:/^[A-Za-z0-9'.\s-]+$/"],
            'description' => [$presence, 'string', 'min:2', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => 'Article Title is required.',
            'name.regex'      => 'Invalid article title.',
            'name.min'        => 'Article Title must be at least :min characters.',
            'name.max'        => 'Article Title must not exceed :max characters.',

            'description.required' => 'Article Content is required.',
            'description.min'      => 'Article Content must be at least :min characters.',
            'description.max'      => 'Article Content must not exceed :max characters.',

            'image.required'   => 'Article Image is required.',
            'image.image'      => 'Invalid image format.',
            'image.mimes'      => 'Invalid image format.',
        ];
    }
}
