<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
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

    public function edit(User $owner): View
    {
        abort_if($owner->isAdmin(), 403);

        return view('admin.owners.edit', compact('owner'));
    }

    /**
     * Change an owner's email and/or set a new password. Administrator accounts are never edited from here.
     */
    public function update(Request $request, User $owner): RedirectResponse
    {
        abort_if($owner->isAdmin(), 403);

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'company_name' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($owner->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $owner->email = $validated['email'];
        $owner->company_name = filled($validated['company_name'] ?? null) ? trim($validated['company_name']) : null;

        $passwordChanged = filled($validated['password'] ?? null);

        if ($passwordChanged) {
            $owner->password = $validated['password'];
            $owner->password_changed_at = null;
            $owner->setRememberToken(Str::random(60));
        }

        $owner->save();

        if ($passwordChanged) {
            $this->endOpenSessions($owner);
        }

        return redirect()->route('admin.owners.index')->with('success', $passwordChanged
            ? "Se actualizaron los datos y la contraseña de {$owner->name}; sus sesiones se cerraron. / {$owner->name}'s details and password were updated; their sessions were closed."
            : "Se actualizaron los datos de {$owner->name}. / {$owner->name}'s details were updated.");
    }

    /**
     * Sign the owner out everywhere after a password change, when sessions are stored in the database.
     */
    private function endOpenSessions(User $owner): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $owner->id)->delete();
        }
    }

    public function toggleStatus(Request $request, User $owner): RedirectResponse
    {
        if ($owner->isAdmin() || $owner->is($request->user())) {
            return back()->with('error', 'No puede suspender a un administrador ni su propia cuenta. / You cannot suspend an administrator or your own account.');
        }

        $owner->is_active = ! $owner->is_active;
        $owner->save();

        return back()->with('success', $owner->is_active
            ? "La cuenta de {$owner->name} fue reactivada."
            : "La cuenta de {$owner->name} fue suspendida y ya no puede entrar.");
    }
}
