<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Creator = 'creator';
    case Reader = 'reader';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Creator => 'Kreator',
            self::Reader => 'Pembaca',
        };
    }

    public function canCreateComics(): bool
    {
        return $this === self::Admin || $this === self::Creator;
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $role): string => $role->value, self::cases());
    }
}
