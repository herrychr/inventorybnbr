<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Support\ReportData;
use Dompdf\Dompdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(private readonly ReportData $reports) {}

    public function index(): View
    {
        return view('reports.index', $this->reports->overview());
    }

    public function assets(Request $request): View
    {
        return $this->render('assets', $request);
    }

    public function mutations(Request $request): View
    {
        return $this->render('mutations', $request);
    }

    public function depreciation(Request $request): View
    {
        return $this->render('depreciation', $request);
    }

    public function export(Request $request, string $report, string $format): Response|BinaryFileResponse
    {
        $dataset = $this->reports->dataset($report, $this->filters($request));
        $timestamp = now()->format('Ymd-His');

        if ($format === 'pdf') {
            return $this->pdfResponse($dataset, $dataset['filename'].'-'.$timestamp.'.pdf');
        }

        return Excel::download(
            new ReportExport($dataset),
            $dataset['filename'].'-'.$timestamp.'.xlsx',
        );
    }

    protected function render(string $report, Request $request): View
    {
        $dataset = $this->reports->dataset($report, $this->filters($request));

        return view('reports.show', [
            'dataset' => $dataset,
            'exportFilters' => $dataset['filters'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    protected function filters(Request $request): array
    {
        $filters = [];

        foreach (['q', 'category', 'room', 'type', 'condition', 'date_from', 'date_to'] as $key) {
            $value = $request->query($key);

            if (is_string($value) && trim($value) !== '') {
                $filters[$key] = trim($value);
            }
        }

        return $filters;
    }

    /**
     * @param  array<string, mixed>  $dataset
     */
    protected function pdfResponse(array $dataset, string $filename): Response
    {
        $html = view('reports.pdf', ['dataset' => $dataset])->render();

        $dompdf = new Dompdf([
            'isRemoteEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
        ]);

        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
