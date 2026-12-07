<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $district = $this->route('district');
        $districtId = is_object($district) ? $district->id : $district;

        $required = $this->isMethod('POST') || $this->isMethod('PUT');

        $fieldRules = $required
            ? ['required']
            : ['sometimes', 'required'];

        return [
            'city_id' => [
                ...$fieldRules,
                'integer',
                Rule::exists('cities', 'id')
                    ->whereNull('deleted_at'),
            ],
            'code' => [
                ...$fieldRules,
                'string',
                'max:10',
                Rule::unique('districts', 'code')->ignore($districtId),
            ],
            'name' => [
                ...$fieldRules,
                'string',
                'max:100',
            ],
        ];
    }
}
