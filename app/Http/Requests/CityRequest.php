<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $city = $this->route('city');

        $cityId = is_object($city) ? $city->id : $city;

        $required = $this->isMethod('POST') || $this->isMethod('PUT');

        $fieldRules = $required
            ? ['required']
            : ['sometimes', 'required'];

        return [
            'province_id' => [
                ...$fieldRules,
                'integer',
                Rule::exists('provinces', 'id')
                    ->whereNull('deleted_at'),
            ],

            'code' => [
                ...$fieldRules,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($cityId),
            ],

            'name' => [
                ...$fieldRules,
                'string',
                'max:100',
            ],
        ];
    }
}
