<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'instructions' => ['nullable', 'string'],
            'course_module_id' => ['nullable', 'exists:course_modules,id'],
            'pass_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:1'],
            'max_attempts' => ['nullable', 'integer', 'min:1'],
            'randomize_questions' => ['boolean'],
            'randomize_options' => ['boolean'],
            'show_results_immediately' => ['boolean'],
            'show_explanations' => ['boolean'],
            'is_published' => ['boolean'],
            'is_mandatory' => ['boolean'],
            'is_final_exam' => ['boolean'],
        ];
    }
}