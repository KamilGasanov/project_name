<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;

class ArticleInput
{
    public static function validate(Request $request, bool $partial = false): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'published_at' => ['required', 'date_format:Y-m-d'],
        ];

        if ($partial) {
            $rules = array_map(fn (array $fieldRules) => ['sometimes', ...$fieldRules], $rules);
        }

        return $request->validate($rules, [
            'title.required' => 'Введите заголовок.',
            'title.string' => 'Заголовок должен быть текстом.',
            'title.max' => 'Заголовок должен содержать не более 255 символов.',
            'body.required' => 'Введите текст статьи.',
            'body.string' => 'Содержимое статьи должно быть текстом.',
            'published_at.required' => 'Укажите дату публикации.',
            'published_at.date_format' => 'Укажите корректную дату публикации.',
        ]);
    }
}
