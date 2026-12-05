<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateIncidentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'      => ['sometimes', 'uuid', 'exists:categories,id'],
            'reference_number' => [
                'sometimes', 'string', 'max:50',
                Rule::unique('incidents', 'reference_number')->ignore($this->route('incident')),
            ],
            'product'          => ['sometimes', 'string', 'max:100'],
            'is_public'        => ['sometimes', 'boolean'],
            'reported_at'      => ['sometimes', 'date'],
            'easting'          => ['sometimes', 'numeric'],
            'northing'         => ['sometimes', 'numeric'],
   
        ];
    }
}
