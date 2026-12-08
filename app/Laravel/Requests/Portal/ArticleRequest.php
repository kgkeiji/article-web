<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Requests\RequestManager;

class ArticleRequest extends RequestManager
{
    public function rules()
    {
        $rules = [
            'name' => "required|between:8,20|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => "required|min:20|max:15000",
            'image' => "required|image|mimes:jpeg,jpg,png|max:5000",
        ];

        if ($this->route('id') !== null) {
            $rules['image'] = "nullable|mimes:jpeg,jpg,png|max:5000";
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'required'    => "Field is required.",
            'name.regex' => "Invalid article title.",
            'name.between' => "Article title should be between 8 to 20 characters only.",
            'description.min' => "Article content must be at least 20 characters.",
            'description.max' => "Article content must not exceed 15000 characters.",
            'image.mimes' => "Invalid image format.",
            'max' => "Maximum file size is 5MB.",
        ];
    }
}
