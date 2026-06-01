<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesAdmin;
use App\Http\Requests\Concerns\RedirectsWithModal;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    use AuthorizesAdmin, RedirectsWithModal;

    protected function modalName(): string
    {
        return 'category-create';
    }

    public function rules(): array
    {
        return [
            'category_name' => ['required', 'string', 'max:50', 'unique:categories,category_name'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active', true)]);
    }
}
