<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'alpha_dash'],
            'type' => ['required', Rule::in(['video', 'theory', 'pdf', 'quiz'])],
            'content' => ['nullable', 'string'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_provider' => ['nullable', Rule::in(['youtube', 'vimeo'])],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['boolean'],
            'is_free_preview' => ['boolean'],
            'is_mandatory' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}