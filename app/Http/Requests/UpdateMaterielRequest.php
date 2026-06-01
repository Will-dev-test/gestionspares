<?php

namespace App\Http\Requests;

use App\Enums\SpareUnit;
use App\Http\Requests\Concerns\AuthorizesAdmin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterielRequest extends FormRequest
{
    use AuthorizesAdmin;

    public function rules(): array
    {
        return [
            'reference' => [
                'required',
                'string',
                'max:50',
                Rule::unique('spares', 'reference')->ignore($this->route('materiel')),
            ],
            'spare_name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'has_serial' => ['required', 'boolean'],
            'unit' => ['required', Rule::enum(SpareUnit::class)],
            'description' => ['nullable', 'string'],
            'min_quantity' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_serial' => $this->boolean('has_serial'),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}
