<?php

namespace App\Exports;

use App\Reports\Report;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private Report $report) {}

    public function array(): array
    {
        return $this->report->rows();
    }

    public function headings(): array
    {
        return array_column($this->report->columns(), 'label');
    }

    public function title(): string
    {
        return mb_substr($this->report::title(), 0, 31);
    }

    public function columnFormats(): array
    {
        $f = [];
        foreach ($this->report->columns() as $i => $c) {
            if ($c['money'] ?? false) {
                $f[Coordinate::stringFromColumnIndex($i + 1)] = '#,##0';
            }
        }

        return $f;
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
