<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Tenant;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService): View
    {
        $user = $request->user();

        // Default preview: current month
        $currentMonth = (int) now()->format('m');
        $currentYear = (int) now()->format('Y');

        $lang = $request->get('lang', 'es');
        $previewData = $reportService->gatherData($user, 'monthly', (string) $currentMonth, $currentYear, null, null, $lang);

        $reports = Report::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $tenants = Tenant::ownedBy($user)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name']);
        $selectedTenantId = $tenants->firstWhere('id', (int) $request->query('tenant_id'))?->id;

        return view('reports.index', compact('previewData', 'reports', 'currentMonth', 'currentYear', 'tenants', 'selectedTenantId'));
    }

    public function generate(Request $request, ReportService $reportService): Response|StreamedResponse
    {
        $validated = $request->validate([
            'period_type' => ['required', 'in:monthly,yearly,custom'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2020,2050'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'format' => ['required', 'in:pdf,excel'],
            'language' => ['nullable', 'in:es,en'],
            'tenant_id' => ['nullable', 'integer', Rule::exists('tenants', 'id')->where('user_id', $request->user()->id)],
        ]);

        $user = $request->user();
        $tenant = isset($validated['tenant_id']) ? Tenant::ownedBy($user)->findOrFail($validated['tenant_id']) : null;
        $lang = $validated['language'] ?? 'es';
        $format = $validated['format'];
        $periodType = $validated['period_type'];

        $data = $reportService->gatherData(
            $user,
            $periodType,
            isset($validated['month']) ? (string) $validated['month'] : null,
            isset($validated['year']) ? (int) $validated['year'] : null,
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null,
            $lang,
            $tenant
        );

        $timestamp = now()->format('Ymd_His');
        $extension = $format === 'pdf' ? 'pdf' : 'xls';
        $fileName = 'reporte_'.($tenant ? 'inquilino_'.$tenant->id.'_' : '').$periodType.'_'.$timestamp.'.'.$extension;
        $storageDir = 'reports';

        Storage::disk('local')->makeDirectory($storageDir);
        $storagePath = $storageDir.'/'.$fileName;

        // Create Report record in database
        $report = Report::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'period_type' => $periodType,
            'start_date' => $data['startDate']->format('Y-m-d'),
            'end_date' => $data['endDate']->format('Y-m-d'),
            'format' => $format,
            'language' => $lang,
            'file_path' => $storagePath,
            'summary' => [
                'totalCollected' => $data['finances']['totalCollected'],
                'totalDue' => $data['finances']['totalDue'],
                'totalPending' => $data['finances']['totalPending'],
                'occupancyRate' => $data['properties']['occupancyRate'],
                'activeLeases' => $data['leases']['activeCount'],
            ],
        ]);

        if ($format === 'pdf') {
            $pdf = $reportService->generatePdf($data);
            $pdfOutput = $pdf->output();

            Storage::disk('local')->put($storagePath, $pdfOutput);

            return response($pdfOutput, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            ]);
        }

        // Excel format
        $excelContent = $reportService->generateExcel($data);
        Storage::disk('local')->put($storagePath, $excelContent);

        return response($excelContent, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function download(Request $request, Report $report): StreamedResponse
    {
        if ($report->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! Storage::disk('local')->exists($report->file_path)) {
            abort(404, 'El archivo del reporte no existe en el servidor.');
        }

        $extension = $report->format === 'pdf' ? 'pdf' : 'xls';
        $downloadName = 'reporte_'.str_replace(' ', '_', strtolower($report->title)).'.'.$extension;

        return Storage::disk('local')->download($report->file_path, $downloadName);
    }

    public function destroy(Request $request, Report $report): RedirectResponse
    {
        if ($report->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($report->file_path && Storage::disk('local')->exists($report->file_path)) {
            Storage::disk('local')->delete($report->file_path);
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Reporte eliminado. / Report deleted.');
    }
}
