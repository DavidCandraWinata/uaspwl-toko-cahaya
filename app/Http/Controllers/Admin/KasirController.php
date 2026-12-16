<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $search = $request->get('search');

        $kasir = User::where('role', 'kasir')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kasir.index', compact('kasir', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:users,name'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Username kasir wajib diisi.',
            'name.unique' => 'Username kasir sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'password' => Hash::make($validated['password']),
            'role' => 'kasir',
        ]);

        return redirect()->route('admin.kasir.index')->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    public function update(Request $request, User $kasir): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        if ($kasir->role !== 'kasir') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('users', 'name')->ignore($kasir->id)],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Username kasir wajib diisi.',
            'name.unique' => 'Username kasir sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $data = ['name' => $validated['name']];
        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $kasir->update($data);

        return redirect()->route('admin.kasir.index')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function destroy(User $kasir): RedirectResponse
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        if ($kasir->role !== 'kasir') {
            abort(403);
        }

        $kasir->delete();

        return redirect()->route('admin.kasir.index')->with('success', 'Akun kasir berhasil dihapus.');
    }
}
