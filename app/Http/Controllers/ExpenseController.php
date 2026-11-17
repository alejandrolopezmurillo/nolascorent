<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $properties = Property::where('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $query = Expense::with('property')
            ->whereHas('property', fn ($q) => $q->where('user_id', $user->id));

        if ($request->filled('property_id')) {
            $query->where('property_id', $request->input('property_id'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->input('end_date'));
        }

        // Resumen y KPIs antes de paginar
        $allUserExpensesQuery = Expense::whereHas('property', fn ($q) => $q->where('user_id', $user->id));
        $totalAllTime = (float) (clone $allUserExpensesQuery)->sum('amount');
        $totalThisMonth = (float) (clone $allUserExpensesQuery)
            ->whereYear('expense_date', now()->year)
            ->whereMonth('expense_date', now()->month)
            ->sum('amount');

        $filteredTotal = (float) (clone $query)->sum('amount');

        $expenses = $query->orderBy('expense_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        $categories = Expense::categories();

        return view('expenses.index', compact(
            'expenses',
            'properties',
            'categories',
            'totalAllTime',
            'totalThisMonth',
            'filteredTotal'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(Expense::categories()))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'redirect_to' => ['nullable', 'string', 'in:property,index'],
        ]);

        $property = Property::findOrFail($validated['property_id']);

        if ($property->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización sobre esta propiedad.');
        }

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('expenses/receipts', 'local');
        }

        $expense = Expense::create([
            'property_id' => $property->id,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'vendor' => $validated['vendor'] ?? null,
            'receipt_path' => $receiptPath,
        ]);

        $message = sprintf(
            'Gasto de $%s registrado exitosamente para la propiedad "%s".',
            number_format((float) $expense->amount, 2),
            $property->name
        );

        if ($request->input('redirect_to') === 'property') {
            return redirect()->route('properties.show', $property)->with('success', $message);
        }

        return redirect()->route('expenses.index')->with('success', $message);
    }

    public function edit(Request $request, Expense $expense): View
    {
        if ($expense->property->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización para editar este gasto.');
        }

        $properties = Property::where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        $categories = Expense::categories();

        return view('expenses.edit', compact('expense', 'properties', 'categories'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        if ($expense->property->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización para editar este gasto.');
        }

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(Expense::categories()))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $newProperty = Property::findOrFail($validated['property_id']);
        if ($newProperty->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización sobre la propiedad asignada.');
        }

        if ($request->hasFile('receipt')) {
            if ($expense->receipt_path && Storage::disk('local')->exists($expense->receipt_path)) {
                Storage::disk('local')->delete($expense->receipt_path);
            }
            $expense->receipt_path = $request->file('receipt')->store('expenses/receipts', 'local');
        }

        $expense->update([
            'property_id' => $newProperty->id,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'vendor' => $validated['vendor'] ?? null,
            'receipt_path' => $expense->receipt_path,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Gasto actualizado. / Expense updated.');
    }

    public function destroy(Request $request, Expense $expense): RedirectResponse
    {
        if ($expense->property->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización para eliminar este gasto.');
        }

        if ($expense->receipt_path && Storage::disk('local')->exists($expense->receipt_path)) {
            Storage::disk('local')->delete($expense->receipt_path);
        }

        $property = $expense->property;
        $expense->delete();

        if ($request->has('redirect_to') && $request->input('redirect_to') === 'property') {
            return redirect()->route('properties.show', $property)->with('success', 'Gasto eliminado. / Expense deleted.');
        }

        return redirect()->route('expenses.index')->with('success', 'Gasto eliminado. / Expense deleted.');
    }

    public function receipt(Request $request, Expense $expense): BinaryFileResponse|Response
    {
        if ($expense->property->user_id !== $request->user()->id) {
            abort(403, 'No tienes autorización para ver este comprobante.');
        }

        if (! $expense->receipt_path || ! Storage::disk('local')->exists($expense->receipt_path)) {
            abort(404, 'Comprobante no encontrado en el almacén.');
        }

        $path = Storage::disk('local')->path($expense->receipt_path);
        $mime = Storage::disk('local')->mimeType($expense->receipt_path) ?? 'application/octet-stream';

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="comprobante_gasto_'.$expense->id.'.'.pathinfo($path, PATHINFO_EXTENSION).'"',
        ]);
    }
}
