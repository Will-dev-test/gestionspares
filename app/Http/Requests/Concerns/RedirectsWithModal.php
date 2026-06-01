<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Contracts\Validation\Validator;

trait RedirectsWithModal
{
    protected function modalName(): string
    {
        return 'form';
    }

    protected function failedValidation(Validator $validator): void
    {
        session()->flash('modal', $this->modalName());

        foreach (['emplacement', 'source', 'site', 'materiel', 'utilisateur', 'category'] as $param) {
            if ($model = $this->route($param)) {
                session()->flash('editing_id', $model->getKey());
                break;
            }
        }

        parent::failedValidation($validator);
    }
}
