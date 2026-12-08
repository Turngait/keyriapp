<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddPlantRequest extends FormRequest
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
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'user_id' => ['required', 'integer'],
            'species' => ['nullable', 'string'],
            'genus'=> ['nullable', 'string'],
            'family'=> ['nullable', 'string'],
            'order'=> ['nullable', 'string'],
            'class'=> ['nullable', 'string'],
            'division'=> ['nullable', 'string'],
            'kingdom'=> ['nullable', 'string'],
            'state'=> ['required', 'string'],
            'gone_date'=> ['nullable', 'string'],
            'start_date'=> ['nullable', 'string'],
            'watering_info'=> ['nullable', 'string'],
            'soil_info'=> ['nullable', 'string'],
            'other_info'=> ['nullable', 'string'],
            'fertilize_info'=> ['nullable', 'string'],
            'field_id'=> ['required', 'integer']
        ];
    }
}
