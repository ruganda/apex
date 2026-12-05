<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case SalesManager = 'sales_manager';
    case Designer = 'designer';
    case Craftsman = 'craftsman';
    case Accountant = 'accountant';
    case Client = 'client';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::SalesManager => 'Sales manager',
            self::Designer => 'Designer',
            self::Craftsman => 'Craftsman',
            self::Accountant => 'Accountant',
            self::Client => 'Client',
        };
    }

    /** @return array<int, self> */
    public static function staff(): array
    {
        return [self::Admin, self::SalesManager, self::Designer, self::Craftsman, self::Accountant];
    }

    public function isStaff(): bool
    {
        return $this !== self::Client;
    }
}
