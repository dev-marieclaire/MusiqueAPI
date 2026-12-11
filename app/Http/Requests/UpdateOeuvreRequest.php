<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOeuvreRequest extends FormRequest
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
        return [
            'title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'genre' => ['sometimes', 'nullable', 'string', 'max:255'],
            'work_number' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'musical_key' => ['sometimes', 'required', 'string', 'max:9'],
            'ensemble' => ['sometimes', 'required', 'string', 'max:255'],
            'catalogue_acronym' => ['sometimes', 'nullable', 'string', 'max:8'],
            'catalogue_number' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'catalogue_subnumber' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'composer_id' => ['sometimes', 'required', 'integer', 'exists:composers,id']
        ];
    }
}
