<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRecordingRequest extends FormRequest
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
            'interpreter' => ['sometimes', 'required', 'string', 'max:255'],
            'recording_year' => ['sometimes', 'required', 'integer', 'min:1888'],
            'length' => ['sometimes', 'required', 'integer', 'min:0'],
            'record_label' => ['sometimes', 'required', 'string', 'max:255'],
            'release_name' => ['sometimes', 'required', 'string', 'max:255'],
            'oeuvre_id' => ['sometimes', 'required', 'integer', 'exists:oeuvres,id']
        ];
    }
}
