<?php

namespace App\Reports;

use App\Models\User;
use Carbon\CarbonImmutable;

/** A tabular operational summary that can be previewed and exported. */
abstract class Report
{
    public function __construct(protected User $user, protected CarbonImmutable $from, protected CarbonImmutable $to) {}

    abstract public static function key(): string;

    abstract public static function title(): string;

    abstract public static function description(): string;

    abstract public static function allows(User $user): bool;

    /** Whether the report uses the date range. */
    public static function dated(): bool
    {
        return true;
    }

    /** @return array<int, array{label: string, align?: string, money?: bool}> */
    abstract public function columns(): array;

    /** @return array<int, array<int, mixed>> */
    abstract public function rows(): array;

    /** @return array<int, array{label: string, value: string}> */
    abstract public function summary(): array;

    public function subtitle(): string
    {
        return static::dated() ? $this->from->format('j M Y').' – '.$this->to->format('j M Y') : 'As of '.now()->format('j M Y, H:i');
    }

    public function filename(string $ext): string
    {
        return static::key().'_'.(static::dated() ? $this->from->format('Y-m-d').'_to_'.$this->to->format('Y-m-d') : now()->format('Y-m-d')).'.'.$ext;
    }

    /** @return array<string, class-string<Report>> */
    public static function registry(): array
    {
        return collect([DailySales::class, ProductionPipeline::class, UnpaidInvoices::class, PaymentsReceived::class, CraftsmanUtilisation::class, MonthlyRevenue::class])
            ->mapWithKeys(fn ($c) => [$c::key() => $c])->all();
    }
}
