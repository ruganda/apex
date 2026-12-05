<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Unpaid = 'unpaid';
    case Partial = 'partial';
    case Paid = 'paid';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Unpaid',
            self::Partial => 'Part-paid',
            self::Paid => 'Paid',
            self::Void => 'Void',
        };
    }

    public function css(): string
    {
        return match ($this) {
            self::Unpaid => 's-draft',
            self::Partial => 's-partial',
            self::Paid => 's-paid',
            self::Void => 's-draft',
        };
    }
}
