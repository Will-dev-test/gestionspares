<?php

namespace App\Enums;

enum StockCondition: string
{
    case New = 'new';
    case Repaired = 'repaired';
    case Reused = 'reused';

    public function translationKey(): string
    {
        return match ($this) {
            self::New => 'stock.condition.new',
            self::Repaired => 'stock.condition.repaired',
            self::Reused => 'stock.condition.reused',
        };
    }
}
