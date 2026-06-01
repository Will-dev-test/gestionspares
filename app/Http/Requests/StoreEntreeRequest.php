<?php

namespace App\Http\Requests;

use App\Enums\StockCondition;
use App\Enums\UserRole;
use App\Models\Spare;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEntreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Storekeeper, UserRole::Admin) ?? false;
    }

    public function rules(): array
    {
        return [
            'spare_id' => ['required', 'exists:spares,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'source_id' => ['required', 'exists:sources,id'],
            'supplied_at' => ['required', 'date'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', Rule::enum(StockCondition::class)],
            'quantity_new' => ['nullable', 'integer', 'min:0'],
            'quantity_repaired' => ['nullable', 'integer', 'min:0'],
            'quantity_reused' => ['nullable', 'integer', 'min:0'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $spare = Spare::find($this->integer('spare_id'));

            if (! $spare) {
                return;
            }

            if ($spare->has_serial) {
                if (! $this->filled('serial_number')) {
                    $validator->errors()->add('serial_number', 'Le numéro de série est obligatoire pour cette pièce.');
                }
                if (! $this->filled('condition')) {
                    $validator->errors()->add('condition', 'L\'état est obligatoire pour cette pièce.');
                }
            } else {
                $new = (int) $this->input('quantity_new', 0);
                $repaired = (int) $this->input('quantity_repaired', 0);
                $reused = (int) $this->input('quantity_reused', 0);

                if ($new + $repaired + $reused < 1) {
                    $validator->errors()->add('quantity_new', 'Indiquez au moins une quantité.');
                }
            }
        });
    }
}
