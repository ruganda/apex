<?php

namespace App\Enums;

enum RevisionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case ChangesRequested = 'changes_requested';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Awaiting client review',
            self::Approved => 'Approved',
            self::ChangesRequested => 'Changes requested',
        };
    }
}
