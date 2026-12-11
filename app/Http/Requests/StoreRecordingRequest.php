<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

use App\Http\Resources\OeuvreResource;

class StoreRecordingRequest extends FormRequest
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
            'interpreter' => ['required', 'string', 'max:255'],
            'recording_year' => ['required', 'integer', 'min:1888'],
            'length' => ['required', 'integer', 'min:0'],
            'record_label' => ['required', 'string', 'max:255'],
            'release_name' => ['required', 'string', 'max:255'],
            'oeuvre_id' => ['required', 'integer', 'exists:oeuvres,id']
        ];
    }
}
