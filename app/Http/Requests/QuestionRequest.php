<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quiz_category_id' => ['required', 'exists:quiz_categories,id'],
            'question' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'explanation' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'answers' => ['required', 'array', 'min:2', 'max:5'],
            'answers.*.answer_text' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'Pertanyaan wajib diisi.',
            'answers.required' => 'Minimal 2 pilihan jawaban wajib diisi.',
            'answers.min' => 'Minimal harus ada 2 pilihan jawaban.',
            'correct_answer.required' => 'Pilih jawaban yang benar.',
        ];
    }
}
