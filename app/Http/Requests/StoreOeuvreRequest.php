<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOeuvreRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'work_number' => ['nullable', 'integer', 'min:0'],
            'musical_key' => ['required', 'string', 'max:9'],
            'ensemble' => ['required', 'string', 'max:255'],
            'catalogue_acronym' => ['nullable', 'string', 'max:8'],
            'catalogue_number' => ['nullable', 'integer', 'min:1'],
            'catalogue_subnumber' => ['nullable', 'integer', 'min:1'],
            'composer_id' => ['required', 'integer', 'exists:composers,id']
        ];
    }
}
