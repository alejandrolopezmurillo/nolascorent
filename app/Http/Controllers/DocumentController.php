<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Lease;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $documents = Document::with(['lease.property', 'lease.tenant'])
            ->whereHas('lease.property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        return view('documents.index', compact('documents'));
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

    public function show(Request $request, Document $document): View
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('documents.show', compact('document'));
    }

    public function download(Request $request, Document $document): StreamedResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return Storage::disk('local')->download($document->file_path, basename($document->file_path));
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        if ($document->lease->property->user_id !== $request->user()->id) {
            abort(403);
        }

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }
}
