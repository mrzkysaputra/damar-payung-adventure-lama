<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CurugRequest;
use App\Models\Curug;
use App\Services\PhotoService;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurugController extends Controller
{
    public function __construct(private PhotoService $photos) {}

    public function index(Request $request): View
    {
        $curugs = Curug::withCount('photos')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q')->toString().'%'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.curugs.index', compact('curugs'));
    }

    public function create(): View
    {
        return view('admin.curugs.create');
    }

    public function store(CurugRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(Curug::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        Curug::create($data);

        return redirect()->route('admin.curugs.index')->with('success', 'Curug berhasil ditambahkan.');
    }

    public function edit(Curug $curug): View
    {
        $curug->load('photos');

        return view('admin.curugs.edit', compact('curug'));
    }

    public function update(CurugRequest $request, Curug $curug): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Slugger::unique(Curug::class, $data['name'], $curug->id);
        $data['is_active'] = $request->boolean('is_active');

        $curug->update($data);

        return redirect()->route('admin.curugs.index')->with('success', 'Curug berhasil diperbarui.');
    }

    public function destroy(Curug $curug): RedirectResponse
    {
        // Curug yang pernah dipesan tidak dihapus agar riwayat transaksi tetap konsisten.
        // if ($curug->ticketOrders()->exists() || $curug->transactions()->exists()) {
        $hasOrders = class_exists(\App\Models\TicketOrder::class) && $curug->ticketOrders()->exists();
        $hasTransactions = class_exists(\App\Models\Transaction::class) && $curug->transactions()->exists();
        if ($hasOrders || $hasTransactions) {
            
            $curug->update(['is_active' => false]);

            return back()->with('success', 'Curug memiliki riwayat transaksi, sehingga dinonaktifkan dan tidak dihapus.');
        }

        $this->photos->deleteAll($curug);
        $curug->delete();

        return back()->with('success', 'Curug dihapus.');
    }
}
