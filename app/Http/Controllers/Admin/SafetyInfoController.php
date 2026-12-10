<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SafetyInfoRequest;
use App\Models\SafetyInfo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SafetyInfoController extends Controller
{
    public function index(): View
    {
        return view('admin.safety.index', [
            'items' => SafetyInfo::orderBy('type')->orderBy('title')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.safety.create');
    }

    public function store(SafetyInfoRequest $request): RedirectResponse
    {
        SafetyInfo::create($request->validated());

        return redirect()->route('admin.safety.index')->with('success', 'Informasi keselamatan ditambahkan.');
    }

    public function edit(SafetyInfo $safetyInfo): View
    {
        return view('admin.safety.edit', compact('safetyInfo'));
    }

    public function update(SafetyInfoRequest $request, SafetyInfo $safetyInfo): RedirectResponse
    {
        $safetyInfo->update($request->validated());

        return redirect()->route('admin.safety.index')->with('success', 'Informasi keselamatan diperbarui.');
    }

    public function destroy(SafetyInfo $safetyInfo): RedirectResponse
    {
        $safetyInfo->delete();

        return back()->with('success', 'Informasi keselamatan dihapus.');
    }
}
