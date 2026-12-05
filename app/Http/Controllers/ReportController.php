<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Reports\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function resolve(Request $request, ?string $key): Report
    {
        $available = collect(Report::registry())->filter(fn ($c) => $c::allows($request->user()));
        abort_if($available->isEmpty(), 403);
        $class = $available->get($key ?? '') ?? ($key ? abort(403) : $available->first());

        $data = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $from = CarbonImmutable::parse($data['from'] ?? today()->startOfMonth())->startOfDay();
        $to = CarbonImmutable::parse($data['to'] ?? today())->startOfDay();
        if ($from->diffInDays($to) > 400) {
            $from = $to->subDays(400);
        }

        return new $class($request->user(), $from, $to);
    }

    public function index(Request $request)
    {
        $report = $this->resolve($request, $request->query('report'));
        $rows = $report->rows();

        return view('reports.index', [
            'report' => $report,
            'available' => collect(Report::registry())->filter(fn ($c) => $c::allows($request->user())),
            'rows' => array_slice($rows, 0, 25),
            'rowCount' => count($rows),
        ]);
    }

    public function export(Request $request, string $key, string $format)
    {
        $report = $this->resolve($request, $key);

        return match ($format) {
            'pdf' => Pdf::loadView('pdf.report', ['report' => $report, 'rows' => $report->rows()])
                ->setPaper('a4', count($report->columns()) > 6 ? 'landscape' : 'portrait')
                ->download($report->filename('pdf')),
            'xlsx' => Excel::download(new ReportExport($report), $report->filename('xlsx'), ExcelFormat::XLSX),
            'csv' => Excel::download(new ReportExport($report), $report->filename('csv'), ExcelFormat::CSV),
        };
    }
}
