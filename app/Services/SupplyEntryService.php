<?php

namespace App\Services;

use App\Enums\StockCondition;
use App\Models\Spare;
use App\Models\Stock;
use App\Models\Supply;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplyEntryService
{
    /** @param  array<string, mixed>  $data */
    public function record(User $storekeeper, array $data): Supply
    {
        return DB::transaction(function () use ($storekeeper, $data) {
            $spare = Spare::query()->lockForUpdate()->findOrFail($data['spare_id']);

            if (! $spare->is_active) {
                throw ValidationException::withMessages([
                    'spare_id' => 'Cette pièce n\'est plus active.',
                ]);
            }

            $supply = Supply::create([
                'spare_id' => $spare->id,
                'location_id' => $data['location_id'],
                'source_id' => $data['source_id'],
                'serial_number' => $data['serial_number'] ?? null,
                'condition' => $data['condition'] ?? null,
                'quantity_new' => $data['quantity_new'] ?? null,
                'quantity_repaired' => $data['quantity_repaired'] ?? null,
                'quantity_reused' => $data['quantity_reused'] ?? null,
                'supplied_at' => $data['supplied_at'],
                'created_by' => $storekeeper->id,
            ]);

            if ($spare->has_serial) {
                $this->addSerializedStock($spare->id, $data);
            } else {
                $this->addQuantifiedStock($spare->id, $data);
            }

            return $supply->load(['spare', 'location', 'source', 'creator']);
        });
    }

    /** @param  array<string, mixed>  $data */
    private function addSerializedStock(int $spareId, array $data): void
    {
        $serial = $data['serial_number'];
        $exists = Stock::query()
            ->where('spare_id', $spareId)
            ->where('location_id', $data['location_id'])
            ->where('serial_number', $serial)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'serial_number' => 'Ce numéro de série existe déjà à cet emplacement.',
            ]);
        }

        Stock::create([
            'spare_id' => $spareId,
            'location_id' => $data['location_id'],
            'serial_number' => $serial,
            'condition' => $data['condition'],
            'comment' => $data['comment'] ?? null,
        ]);
    }

    /** @param  array<string, mixed>  $data */
    private function addQuantifiedStock(int $spareId, array $data): void
    {
        $new = (int) ($data['quantity_new'] ?? 0);
        $repaired = (int) ($data['quantity_repaired'] ?? 0);
        $reused = (int) ($data['quantity_reused'] ?? 0);

        if ($new === 0 && $repaired === 0 && $reused === 0) {
            throw ValidationException::withMessages([
                'quantity_new' => 'Indiquez au moins une quantité.',
            ]);
        }

        $line = Stock::query()
            ->where('spare_id', $spareId)
            ->where('location_id', $data['location_id'])
            ->whereNull('serial_number')
            ->lockForUpdate()
            ->first();

        if ($line) {
            if ($new > 0) {
                $line->increment('quantity_new', $new);
            }
            if ($repaired > 0) {
                $line->increment('quantity_repaired', $repaired);
            }
            if ($reused > 0) {
                $line->increment('quantity_reused', $reused);
            }

            if (! empty($data['comment'])) {
                $line->update([
                    'comment' => trim(($line->comment ? $line->comment."\n" : '').$data['comment']),
                ]);
            }

            return;
        }

        Stock::create([
            'spare_id' => $spareId,
            'location_id' => $data['location_id'],
            'quantity_new' => $new,
            'quantity_repaired' => $repaired,
            'quantity_reused' => $reused,
            'comment' => $data['comment'] ?? null,
        ]);
    }
}
