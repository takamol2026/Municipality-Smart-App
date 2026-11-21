<?php

namespace App\Http\Controllers;

use App\Enums\RecordStatus;
use App\Http\Requests\UserStoreValidation;
use App\Http\Requests\UserUpdateValidation;
use App\Models\User;
use App\Support\AccessCatalog;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with('roles')
            ->when($request->filled('name'), function ($query) use ($request) {
                $name = $request->string('name');

                $query->where(function ($inner) use ($name) {
                    $inner->where('name', 'like', '%'.$name.'%')
                        ->orWhere('last_name', 'like', '%'.$name.'%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(UserStoreValidation $request): RedirectResponse
    {
        $validated = $request->validated();
        $accountType = $validated['account_type'];
        $permissions = $validated['permissions'] ?? [];
        unset($validated['account_type'], $validated['permissions']);
        $validated['status'] = RecordStatus::from($validated['status']);

        DB::transaction(function () use ($validated, $accountType, $permissions): void {
            $user = User::create($validated);
            $user->syncAccess($accountType, is_array($permissions) ? $permissions : []);
        });

        return redirect()
            ->route('users.index')
            ->with('success', __('users.saved'));
    }

    public function edit(User $user): View
    {
        $user->load('roles');

        return view('users.edit', compact('user'));
    }

    public function update(UserUpdateValidation $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $accountType = $validated['account_type'];
        $permissions = $validated['permissions'] ?? [];
        unset($validated['account_type'], $validated['permissions']);

        if ($blocked = $this->guardAccountChange($request, $user, $accountType)) {
            return $blocked;
        }

        $validated['status'] = RecordStatus::from($validated['status']);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        DB::transaction(function () use ($user, $validated, $accountType, $permissions): void {
            $user->update($validated);
            $user->syncAccess($accountType, is_array($permissions) ? $permissions : []);
        });

        return redirect()
            ->route('users.index')
            ->with('success', __('users.updated'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->isSuperAdmin() && ! $request->user()?->isSuperAdmin()) {
            abort(403);
        }

        if ($user->is($request->user())) {
            return redirect()
                ->route('users.index')
                ->with('error', __('users.delete_self'));
        }

        if ($user->isSuperAdmin() && ! $this->anotherSuperAdminExists($user)) {
            return redirect()
                ->route('users.index')
                ->with('error', __('access.last_super_admin'));
        }

        try {
            $user->delete();
        } catch (QueryException) {
            return redirect()
                ->route('users.index')
                ->with('error', __('users.delete_blocked'));
        }

        return redirect()
            ->route('users.index')
            ->with('success', __('users.deleted'));
    }

    private function guardAccountChange(Request $request, User $user, string $accountType): ?RedirectResponse
    {
        if ($user->isSuperAdmin() && ! $request->user()?->isSuperAdmin()) {
            abort(403);
        }

        if ($accountType === 'super_admin' || ! $user->isSuperAdmin()) {
            return null;
        }

        if ($user->is($request->user())) {
            return back()
                ->withInput()
                ->withErrors(['account_type' => __('access.keep_own_super_admin')]);
        }

        if (! $this->anotherSuperAdminExists($user)) {
            return back()
                ->withInput()
                ->withErrors(['account_type' => __('access.last_super_admin')]);
        }

        return null;
    }

    private function anotherSuperAdminExists(User $user): bool
    {
        return User::query()
            ->whereKeyNot($user->id)
            ->whereHas('roles', fn ($query) => $query->where('slug', AccessCatalog::superAdminSlug()))
            ->exists();
    }
}
