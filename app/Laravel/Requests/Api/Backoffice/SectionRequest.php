<?php

namespace App\Laravel\Requests\Api\Backoffice;

use Illuminate\Validation\Rule;

class SectionRequest
{
    public static function rules(?string $section, array $sections, array $titleSections): array
    {
        $titleRules = in_array($section, $titleSections, true)
            ? ['required', 'string']
            : ['nullable', 'string'];

        $rules = [
            'section' => ['required', 'string', Rule::in($sections)],
            'title' => $titleRules,
            'content' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];

        return $rules;
    }

    public static function messages(array $sections): array
    {
        $availableSections = implode(', ', $sections);

        $messages = [
            'section.required' => 'Choose a section. Available sections: '.$availableSections.'.',
            'section.in' => 'The selected section is invalid. Available sections: '.$availableSections.'.',
        ];

        return $messages;
    }
}
