<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesAdmin;
use App\Http\Requests\Concerns\RedirectsWithModal;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmplacementRequest extends FormRequest
{
    use AuthorizesAdmin, RedirectsWithModal;

    protected function modalName(): string
    {
        return 'emplacement-edit-'.$this->route('emplacement')?->id;
    }

    public function rules(): array
    {
        return [
            'location_name' => ['required', 'string', 'max:10'],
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
