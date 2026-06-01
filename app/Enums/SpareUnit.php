<?php

namespace App\Enums;

enum SpareUnit: string
{
    case Piece = 'piece';
    case Meter = 'meter';
    case Roll = 'roll';
    case Reel = 'reel';
    case Box = 'box';
    case Kit = 'kit';
    case Pair = 'pair';
    case RackUnit = 'rack_unit';
    case Set = 'set';

    public function translationKey(): string
    {
        return 'units.'.$this->value;
    }

    /** Valeur en base (y compris anciennes saisies libres). */
    public static function fromStored(?string $value): self
    {
        if ($value === null || $value === '') {
            return self::Piece;
        }

        $unit = self::tryFrom($value);

        if ($unit !== null) {
            return $unit;
        }

        return match (mb_strtolower(trim($value))) {
            'pièce', 'pièces', 'pcs', 'pc', 'unité', 'unités', 'u' => self::Piece,
            'm', 'mètre', 'mètres', 'metre', 'metres' => self::Meter,
            'rouleau', 'rouleaux' => self::Roll,
            'bobine', 'bobines' => self::Reel,
            'boîte', 'boite', 'boîtes', 'boites' => self::Box,
            'kit', 'kits' => self::Kit,
            'paire', 'paires' => self::Pair,
            'lot', 'lots' => self::Set,
            default => self::Piece,
        };
    }
}
