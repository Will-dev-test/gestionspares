<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Storekeeper = 'storekeeper';
    case Technician = 'technician';

    /** Valeur lue en base (vide, ancien schéma FR, etc.). */
    public function translationKey(): string
    {
        return match ($this) {
            self::Admin => 'roles.admin',
            self::Manager => 'roles.manager',
            self::Storekeeper => 'roles.storekeeper',
            self::Technician => 'roles.technician',
        };
    }

    public static function fromStored(?string $value): self
    {
        if ($value === null || $value === '') {
            return self::Technician;
        }

        $role = self::tryFrom($value);

        if ($role !== null) {
            return $role;
        }

        return match ($value) {
            'superadmin' => self::Admin,
            'magasinier' => self::Storekeeper,
            'technicien' => self::Technician,
            default => self::Technician,
        };
    }
}
