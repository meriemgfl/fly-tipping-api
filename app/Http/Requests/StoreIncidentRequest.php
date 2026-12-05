<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentRequest extends FormRequest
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
            'category_id'      => ['required', 'uuid', 'exists:categories,id'],
            'reference_number' => ['required', 'string', 'max:50', 'unique:incidents,reference_number'],
            'product'          => ['sometimes', 'string', 'max:100'],
            'is_public'        => ['sometimes', 'boolean'],
            'reported_at'      => ['required', 'date'],
            'easting'          => ['required', 'numeric'],
            'northing'         => ['required', 'numeric'],
        ];
    }
}
