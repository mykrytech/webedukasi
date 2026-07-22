<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $gameId = $this->route('game')?->id;

        return [
            'name' => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($gameId) {
                    $slug = Str::slug($value);
                    $exists = Game::where('slug', $slug)
                        ->when($gameId, fn ($query) => $query->where('id', '!=', $gameId))
                        ->exists();

                    if ($exists) {
                        $fail('Nama game "' . $value . '" sudah digunakan. Silakan gunakan nama lain.');
                    }
                },
            ],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('games', 'slug')->ignore($gameId)],
            'type' => ['required', Rule::in(['drag_drop', 'puzzle', 'tebak_tempat_sampah'])],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'config' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama game wajib diisi.',
        ];
    }
}
