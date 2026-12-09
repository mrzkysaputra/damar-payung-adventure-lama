<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $accounts = User::where('role', 'admin')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();
                $query->where(fn ($q) => $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%"));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        return view('admin.accounts.create');
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['role'] = 'admin';

        User::create($data);   // password di-hash otomatis oleh cast 'hashed'

        return redirect()->route('admin.accounts.index')->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(User $account): View
    {
        abort_unless($account->isAdmin(), 404);

        return view('admin.accounts.edit', compact('account'));
    }

    public function update(UpdateAdminRequest $request, User $account): RedirectResponse
    {
        abort_unless($account->isAdmin(), 404);

        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);   // kosong = kata sandi tidak diubah
        }

        $account->update($data);

        return redirect()->route('admin.accounts.index')->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $account): RedirectResponse
    {
        abort_unless($account->isAdmin(), 404);

        if ($account->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin.');
        }

        $account->delete();

        return back()->with('success', 'Akun admin dihapus.');
    }
}
