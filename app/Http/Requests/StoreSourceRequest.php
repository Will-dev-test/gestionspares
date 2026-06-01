<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesAdmin;
use App\Http\Requests\Concerns\RedirectsWithModal;
use Illuminate\Foundation\Http\FormRequest;

class StoreSourceRequest extends FormRequest
{
    use AuthorizesAdmin, RedirectsWithModal;

    protected function modalName(): string
    {
        return 'source-create';
    }

    public function rules(): array
    {
        return [
            'source_name' => ['required', 'string', 'max:50', 'unique:sources,source_name'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active', true)]);
    }
}
