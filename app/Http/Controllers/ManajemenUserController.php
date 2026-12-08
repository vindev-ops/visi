<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ManajemenUserController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'petugas'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $userList = User::query()
            ->when($validated['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($validated['role'] ?? null, function (Builder $query, string $role): void {
                $query->where('role', $role);
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('manajemen_user.index', [
            'userList' => $userList,
            'filters' => $validated,
        ]);
    }

    public function create(): View
    {
        return view('manajemen_user.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        unset($validated['password_confirmation']);
        $validated['is_active'] = true;

        User::query()->create($validated);

        return to_route('manajemen-user.index')
            ->with('status', 'Akun pengguna berhasil dibuat.');
    }
}
