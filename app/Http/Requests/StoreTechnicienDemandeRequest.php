<?php

namespace App\Http\Requests;

use App\Models\Spare;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTechnicienDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'exists:sites,id'],
            'reason' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.spare_id' => ['required', 'exists:spares,id', 'distinct'],
            'items.*.quantity_requested' => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $spareIds = collect($this->input('items', []))->pluck('spare_id')->filter();
            $duplicateIds = $spareIds->duplicates()->unique()->values();

            if ($duplicateIds->isEmpty()) {
                return;
            }

            $names = Spare::query()
                ->whereIn('id', $duplicateIds)
                ->orderBy('spare_name')
                ->pluck('spare_name')
                ->join(', ');

            $validator->errors()->add(
                'items',
                'Pièces en double : '.$names,
            );
        });
    }

    public function messages(): array
    {
        return [
            'items.*.spare_id.distinct' => 'Cette pièce est déjà sélectionnée sur une autre ligne.',
        ];
    }
}
