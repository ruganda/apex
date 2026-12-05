<?php

namespace App\Enums;

enum OrderStage: string
{
    case Design = 'design';
    case DesignApproved = 'design_approved';
    case InProduction = 'in_production';
    case QualityCheck = 'quality_check';
    case Ready = 'ready';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Design => 'Design & revisions',
            self::DesignApproved => 'Design approved',
            self::InProduction => 'In production',
            self::QualityCheck => 'Quality check',
            self::Ready => 'Ready for delivery',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Design => 'Design',
            self::DesignApproved => 'Approved',
            self::Ready => 'Ready',
            default => $this->label(),
        };
    }

    /** CSS modifier for the .status dot */
    public function css(): string
    {
        return match ($this) {
            self::Design => 's-design',
            self::DesignApproved => 's-approved',
            self::InProduction => 's-production',
            self::QualityCheck => 's-qc',
            self::Ready => 's-ready',
            self::Delivered => 's-delivered',
            self::Cancelled => 's-draft',
        };
    }

    public function position(): int
    {
        return array_search($this, self::pipeline(), true);
    }

    public function next(): ?self
    {
        $p = self::pipeline();
        $i = array_search($this, $p, true);

        return $i === false ? null : ($p[$i + 1] ?? null);
    }

    public function isOpen(): bool
    {
        return ! in_array($this, [self::Delivered, self::Cancelled], true);
    }

    /** Stages in which bench hours are still being consumed. */
    public function consumesCapacity(): bool
    {
        return in_array($this, [self::Design, self::DesignApproved, self::InProduction, self::QualityCheck], true);
    }

    /** @return array<int, self> */
    public static function pipeline(): array
    {
        return [self::Design, self::DesignApproved, self::InProduction, self::QualityCheck, self::Ready, self::Delivered];
    }

    /** @return array<int, self> */
    public static function open(): array
    {
        return array_values(array_filter(self::pipeline(), fn (self $s) => $s->isOpen()));
    }
}
