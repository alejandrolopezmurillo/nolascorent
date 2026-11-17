<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Lease;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Same 20 MB limit applied to regular file uploads.
     */
    private const MAX_CAMERA_PHOTO_BYTES = 20 * 1024 * 1024;

    public function index(Request $request): View
    {
        $user = $request->user();

        $documents = Document::with(['lease.property', 'lease.tenant'])
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(20);

        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('id', 'desc')
            ->get();

        return view('documents.index', compact('documents', 'leases'));
    }

    public function create(Request $request): View
    {
        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return view('documents.create', compact('leases'));
    }

    public function store(Request $request, DocumentService $service): RedirectResponse
    {
        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'type' => ['required', 'in:lease,addendum,notice'],
            'data' => ['nullable', 'array'],
        ]);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);

        // Authorize landlord owns property
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $document = $service->generate($lease, $validated['type'], $validated['data'] ?? []);

        return redirect()->route('documents.index')->with('success', ucfirst($validated['type']).' generated successfully.');
    }

    public function upload(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'type' => ['required', 'in:lease,addendum,notice'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:20480'],
            'camera_photo' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lease = Lease::with(['property', 'tenant'])->findOrFail($validated['lease_id']);

        // Authorize landlord owns property
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $hasFile = $request->hasFile('file');
        $cameraPhotoData = null;

        if (! $hasFile && ! empty($validated['camera_photo'])) {
            $cameraPhotoData = $this->decodeCameraPhoto($validated['camera_photo']);

            if ($cameraPhotoData === null) {
                return back()->withErrors(['camera_photo' => 'La foto capturada no es válida. Vuelve a tomarla e inténtalo de nuevo.']);
            }
        }

        if (! $hasFile && $cameraPhotoData === null) {
            return back()->with('error', 'Adjunte un archivo (PDF o imagen) o tome una foto del contrato. / Attach a file (PDF or image) or take a photo of the lease.');
        }

        $source = 'file_upload';
        $originalName = null;
        $mimeType = null;
        $fileSize = 0;

        if ($hasFile) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getMimeType();
            $fileSize = $uploadedFile->getSize();
            $extension = $uploadedFile->getClientOriginalExtension() ?: 'pdf';
            $filename = sprintf('%s_%s_%s.%s', $validated['type'], $lease->id, Str::uuid(), $extension);
            $path = $uploadedFile->storeAs('documents/uploaded', $filename, 'local');
        } else {
            $source = 'camera_photo';
            $imageData = $cameraPhotoData;
            $mimeType = 'image/jpeg';
            $fileSize = strlen($imageData);
            $originalName = 'foto_contrato_'.now()->format('Ymd_His').'.jpg';
            $filename = sprintf('%s_%s_%s.jpg', $validated['type'], $lease->id, Str::uuid());
            $path = 'documents/uploaded/'.$filename;
            Storage::disk('local')->put($path, $imageData);
        }

        Document::create([
            'lease_id' => $lease->id,
            'type' => $validated['type'],
            'file_path' => $path,
            'data' => [
                'source' => $source,
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'notes' => $validated['notes'] ?? null,
                'uploaded_by' => $request->user()->id,
                'uploaded_at' => now()->toIso8601String(),
            ],
        ]);

        return redirect()->route('documents.index')->with(
            'success',
            'Contrato guardado exitosamente en el almacén del sistema y relacionado al Contrato #'.$lease->id.' ('.$lease->property->name.').'
        );
    }

    /**
     * Decode a base64 image data URI captured by the camera, or null when it is malformed or too large.
     */
    private function decodeCameraPhoto(string $dataUri): ?string
    {
        if (! preg_match('#^data:image/[a-z0-9.+-]+;base64,(.+)$#is', $dataUri, $matches)) {
            return null;
        }

        $imageData = base64_decode($matches[1], true);

        if ($imageData === false || $imageData === '' || strlen($imageData) > self::MAX_CAMERA_PHOTO_BYTES) {
            return null;
        }

        return $imageData;
    }

    public function show(Request $request, Document $document): View
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('documents.show', compact('document'));
    }

    public function preview(Request $request, Document $document): BinaryFileResponse|StreamedResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Documento no encontrado en el almacén del sistema.');
        }

        $path = Storage::disk('local')->path($document->file_path);
        $mime = Storage::disk('local')->mimeType($document->file_path) ?? 'application/octet-stream';

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.basename($document->file_path).'"',
        ]);
    }

    public function download(Request $request, Document $document): StreamedResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $downloadName = $document->data['original_name'] ?? basename($document->file_path);

        return Storage::disk('local')->download($document->file_path, $downloadName);
    }

    public function edit(Request $request, Document $document): View
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $leases = Lease::with(['property', 'tenant'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return view('documents.edit', compact('document', 'leases'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'lease_id' => ['required', 'exists:leases,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lease = Lease::with('property')->findOrFail($validated['lease_id']);
        if ($lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $data = $document->data ?? [];
        if (! empty($validated['title'])) {
            $data['original_name'] = $validated['title'];
        }
        if (isset($validated['notes'])) {
            $data['notes'] = $validated['notes'];
        }

        $document->update([
            'lease_id' => $lease->id,
            'data' => $data,
        ]);

        return redirect()->route('documents.index')->with('success', 'Documento actualizado. / Document updated.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Documento eliminado. / Document deleted.');
    }
}
