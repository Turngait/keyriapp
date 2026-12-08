<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EditFieldRequest extends FormRequest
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
            "id" => ['required', 'integer'],
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'integer'],
            'struct' => ['required', 'string'],
            'user_id' => ['required', 'integer'],
            "date_started" => ['required', 'string'],
            "width" => ['nullable', 'integer'],
            "length" => ['nullable','integer'],
            "value" => ['nullable', 'integer'],
            "air_capacity" => ['nullable', 'integer'],
            "density" => ['nullable', 'integer'],
            "water_yield" => ['nullable', 'integer'],
            "heat_capacity" => ['nullable', 'integer'],
            "cation_exchange_capacity" => ['nullable', 'integer'],
            "osmolality" => ['nullable', 'integer'],
            "ph_buffering_capacity" => ['nullable', 'integer'],
            "respiration" => ['nullable', 'integer'],
            "carbon_to_nitrogen_ratio" => ['nullable', 'integer'],
        ];
    }
}
