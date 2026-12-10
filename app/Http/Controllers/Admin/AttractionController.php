<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttractionRequest;
use App\Models\Attraction;
use App\Services\PhotoService;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttractionController extends Controller
{
    public function __construct(private PhotoService $photos) {}

    public function index(Request $request): View
    {
        $attractions = Attraction::withCount('packages')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q')->toString().'%'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attractions.index', compact('attractions'));
    }

    public function create(): View
    {
        return view('admin.attractions.create');
    }

    public function store(AttractionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $attraction = Attraction::create([
                'name' => $request->input('name'),
                'slug' => Slugger::unique(Attraction::class, $request->input('name')),
                'description' => $request->input('description'),
                'is_active' => $request->boolean('is_active'),
            ]);

            $attraction->packages()->create([
                'name' => $request->input('package_name'),
                'price' => $request->input('package_price'),
            ]);
        });

        return redirect()->route('admin.attractions.index')->with('success', 'Wahana beserta paket pertamanya berhasil ditambahkan.');
    }

    public function edit(Attraction $attraction): View
    {
        $attraction->load('packages.photos');

        return view('admin.attractions.edit', compact('attraction'));
    }

    public function update(AttractionRequest $request, Attraction $attraction): RedirectResponse
    {
        $attraction->update([
            'name' => $request->input('name'),
            'slug' => Slugger::unique(Attraction::class, $request->input('name'), $attraction->id),
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.attractions.index')->with('success', 'Wahana berhasil diperbarui.');
    }

    public function destroy(Attraction $attraction): RedirectResponse
    {
        $hasHistory = $attraction->packages()->whereHas('transactions')->exists();

        if ($hasHistory) {
            $attraction->update(['is_active' => false]);

            return back()->with('success', 'Wahana memiliki riwayat transaksi, sehingga dinonaktifkan dan tidak dihapus.');
        }

        foreach ($attraction->packages as $package) {
            $this->photos->deleteAll($package);
        }

        $attraction->delete();

        return back()->with('success', 'Wahana dihapus.');
    }
}