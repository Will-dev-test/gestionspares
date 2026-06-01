<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesAdmin;
use App\Http\Requests\Concerns\RedirectsWithModal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    use AuthorizesAdmin, RedirectsWithModal;

    protected function modalName(): string
    {
        return 'category-edit-'.$this->route('category')?->id;
    }

    public function rules(): array
    {
        return [
            'category_name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'category_name')->ignore($this->route('category')),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge(['is_active' => $this->boolean('is_active')]);
        }
    }
}
