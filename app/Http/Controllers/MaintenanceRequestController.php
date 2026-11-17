<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = MaintenanceRequest::with(['property', 'tenant', 'lease'])
            ->whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);

        $totalCount = MaintenanceRequest::whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))->count();
        $pendingCount = MaintenanceRequest::whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))->whereIn('status', ['open', 'in_progress'])->count();
        $completedCount = MaintenanceRequest::whereHas('property', fn ($q) => $q->where('user_id', $request->user()->id))->whereIn('status', ['completed', 'closed'])->count();

        return view('maintenance.index', compact('requests', 'totalCount', 'pendingCount', 'completedCount'));
    }

    public function show(Request $request, MaintenanceRequest $maintenanceRequest): View
    {
        if ($maintenanceRequest->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('maintenance.show', compact('maintenanceRequest'));
    }

    public function edit(Request $request, MaintenanceRequest $maintenanceRequest): View
    {
        if ($maintenanceRequest->property->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('maintenance.edit', compact('maintenanceRequest'));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        if ($maintenanceRequest->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,completed,closed'],
            'priority' => ['sometimes', 'in:low,medium,high,emergency'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string', 'max:5000'],
        ]);

        $maintenanceRequest->update($validated);

        return redirect()->route('maintenance.index')->with('success', 'Solicitud de mantenimiento actualizada. / Maintenance request updated.');
    }

    public function destroy(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        if ($maintenanceRequest->property->user_id !== $request->user()->id) {
            abort(403);
        }

        $maintenanceRequest->delete();

        return redirect()->route('maintenance.index')->with('success', 'Solicitud eliminada. / Request deleted.');
    }
}
