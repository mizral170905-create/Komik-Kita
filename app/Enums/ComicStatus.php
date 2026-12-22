<?php

namespace App\Enums;

enum ComicStatus: string
{
    case Ongoing = 'ongoing';
    case Completed = 'completed';
    case Hiatus = 'hiatus';

    public function label(): string
    {
        return match ($this) {
            self::Ongoing => 'Sedang Berjalan',
            self::Completed => 'Tamat',
            self::Hiatus => 'Hiatus',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $status): string => $status->value, self::cases());
    }
}
