<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateComposerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Hay cuatro Strauss, Richard, Johann I, II y III
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'lastname' => ['sometimes', 'required', 'string', 'max:255'],
            'birth_year' => ['sometimes', 'required', 'date'],
            'death_year' => ['nullable', 'date', 'after:birth_year'],
            'period' => ['sometimes', 'required', 'string', 'max:255']
        ];
    }
}
