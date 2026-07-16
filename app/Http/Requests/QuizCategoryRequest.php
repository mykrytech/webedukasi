<?php

namespace App\Http\Requests;

use App\Models\QuizCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuizCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('quiz_category')?->id;

        return [
            'name' => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($categoryId) {
                    $slug = Str::slug($value);
                    $exists = QuizCategory::where('slug', $slug)
                        ->when($categoryId, fn ($query) => $query->where('id', '!=', $categoryId))
                        ->exists();

                    if ($exists) {
                        $fail('Nama kategori "' . $value . '" sudah digunakan. Silakan gunakan nama lain.');
                    }
                },
            ],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('quiz_categories', 'slug')->ignore($categoryId)],
            'icon' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'time_limit' => ['required', 'integer', 'min:60'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
        ];
    }
}
