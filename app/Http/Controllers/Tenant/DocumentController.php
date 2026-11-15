<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Tenant;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(string $token, Document $document): StreamedResponse
    {
        $tenant = Tenant::findByAccessKey($token) ?? abort(404);

        if ($document->lease?->tenant_id !== $tenant->id) {
            abort(403);
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Documento no encontrado en el almacén del sistema.');
        }

        $downloadName = $document->data['original_name'] ?? basename($document->file_path);

        return Storage::disk('local')->download($document->file_path, $downloadName);
    }
}
