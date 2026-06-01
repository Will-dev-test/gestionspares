<?php

namespace App\Services;

use App\Models\RequestItem;
use App\Models\Stock;
use Illuminate\Validation\ValidationException;

class StockDispatchService
{
    /** @var list<string> */
    private const QUANTITY_COLUMNS = ['quantity_new', 'quantity_repaired', 'quantity_reused'];

    public function dispatchForItem(RequestItem $item, int $quantity, ?int $locationId = null): void
    {
        if ($quantity <= 0) {
            return;
        }

        $item->loadMissing('spare');
        $spare = $item->spare;

        if ($spare->has_serial) {
            $this->dispatchSerialized($item->spare_id, $quantity, $locationId);
        } else {
            $this->dispatchQuantified($item->spare_id, $quantity, $locationId);
        }
    }

    public function availableQuantity(int $spareId, ?int $locationId = null): int
    {
        $spare = \App\Models\Spare::findOrFail($spareId);

        if ($spare->has_serial) {
            return $this->serializedStockQuery($spareId, $locationId)->count();
        }

        return $this->quantifiedStockQuery($spareId, $locationId)->get()->sum(
            fn (Stock $line) => (int) $line->quantity_new + (int) $line->quantity_repaired + (int) $line->quantity_reused
        );
    }

    private function dispatchSerialized(int $spareId, int $quantity, ?int $locationId): void
    {
        $lines = $this->serializedStockQuery($spareId, $locationId)
            ->orderBy('id')
            ->lockForUpdate()
            ->limit($quantity)
            ->get();

        if ($lines->count() < $quantity) {
            throw ValidationException::withMessages([
                'stock' => 'Stock insuffisant pour cette pièce sérialisée.',
            ]);
        }

        Stock::query()->whereIn('id', $lines->pluck('id'))->delete();
    }

    private function dispatchQuantified(int $spareId, int $quantity, ?int $locationId): void
    {
        $remaining = $quantity;

        $lines = $this->quantifiedStockQuery($spareId, $locationId)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($lines as $line) {
            if ($remaining <= 0) {
                break;
            }

            foreach (self::QUANTITY_COLUMNS as $column) {
                if ($remaining <= 0) {
                    break;
                }

                $available = (int) $line->{$column};

                if ($available <= 0) {
                    continue;
                }

                $take = min($remaining, $available);
                $line->decrement($column, $take);
                $remaining -= $take;
            }
        }

        if ($remaining > 0) {
            throw ValidationException::withMessages([
                'stock' => 'Stock insuffisant pour cette pièce.',
            ]);
        }
    }

    /** @return \Illuminate\Database\Eloquent\Builder<Stock> */
    private function serializedStockQuery(int $spareId, ?int $locationId)
    {
        return Stock::query()
            ->where('spare_id', $spareId)
            ->whereNotNull('serial_number')
            ->when($locationId, fn ($q) => $q->where('location_id', $locationId));
    }

    /** @return \Illuminate\Database\Eloquent\Builder<Stock> */
    private function quantifiedStockQuery(int $spareId, ?int $locationId)
    {
        return Stock::query()
            ->where('spare_id', $spareId)
            ->whereNull('serial_number')
            ->where(function ($query) {
                $query->where('quantity_new', '>', 0)
                    ->orWhere('quantity_repaired', '>', 0)
                    ->orWhere('quantity_reused', '>', 0);
            })
            ->when($locationId, fn ($q) => $q->where('location_id', $locationId));
    }
}
