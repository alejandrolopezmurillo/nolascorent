<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerController extends Controller
{
    /**
     * Every account on the platform with what it manages. Only counts are shown, never the owner's data.
     */
    public function index(): View
    {
        $owners = User::withCount(['properties', 'tenants'])->orderByDesc('created_at')->paginate(20);

        return view('admin.owners.index', compact('owners'));
    }

    public function toggleStatus(Request $request, User $owner): RedirectResponse
    {
        if ($owner->isAdmin() || $owner->is($request->user())) {
            return back()->with('error', 'No puedes suspender a un administrador ni a tu propia cuenta.');
        }

        $owner->is_active = ! $owner->is_active;
        $owner->save();

        return back()->with('success', $owner->is_active
            ? "La cuenta de {$owner->name} fue reactivada."
            : "La cuenta de {$owner->name} fue suspendida y ya no puede entrar.");
    }
}
