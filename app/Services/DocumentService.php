<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Lease;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService
{
    public function generate(Lease $lease, string $type, array $data = []): Document
    {
        $lease->load(['property', 'tenant']);

        $view = match ($type) {
            'addendum' => 'documents.addendum',
            'notice' => 'documents.notice',
            default => 'documents.lease',
        };

        $html = view($view, [
            'lease' => $lease,
            'property' => $lease->property,
            'tenant' => $lease->tenant,
            'data' => $data,
            'generated_at' => now(),
        ])->render();

        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'portrait');

        $filename = sprintf('%s_%s_%s.pdf', $type, $lease->id, Str::uuid());
        $path = 'documents/'.$filename;

        Storage::disk('local')->put($path, $pdf->output());

        return Document::create([
            'lease_id' => $lease->id,
            'type' => $type,
            'file_path' => $path,
            'data' => $data,
        ]);
    }

    public function download(Document $document): StreamedResponse
    {
        return Storage::disk('local')->download($document->file_path, basename($document->file_path));
    }
}
