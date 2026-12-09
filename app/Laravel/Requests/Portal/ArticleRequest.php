<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Requests\RequestManager;

class ArticleRequest extends RequestManager
{
    public function rules()
    {
        $rules = [
            'name' => "required|string||min:20|max:100|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => "required|string||min:20|max:15000",
            'image' => "required|image|mimes:jpeg,jpg,png|max:5000",
        ];

        if ($this->route('id') !== null) {
            $rules['image'] = "nullable|image|mimes:jpeg,jpg,png|max:5000";
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Article title is required.',
            'name.min'        => 'Article Title must be at least :min characters.',
            'name.max'        => 'Article Title must not exceed :max characters.',
            'name.regex' => "Invalid article title.",

            'description.required' => 'Article content is required.',
            'description.min' => 'Article content must be at least :min characters.',
            'description.max' => 'Article content must not exceed :max characters.',

            'image.required'   => 'Article thumbnail is required.',
            'image.mimes'      => 'Only JPG, PNG, and WEBP images are allowed.',
            'image.max' => "Maximum file size is 5MB.",
        ];
    }
}
