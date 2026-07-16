<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizSubmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quiz_category_id' => ['required', 'exists:quiz_categories,id'],
            'participant_name' => ['required', 'string', 'max:255'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'time_taken' => ['required', 'integer', 'min:0'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'exists:questions,id'],
            'answers.*.answer_id' => ['nullable', 'exists:answers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'participant_name.required' => 'Nama peserta wajib diisi.',
        ];
    }
}
