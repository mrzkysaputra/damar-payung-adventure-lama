<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PackageRequest;
use App\Models\Attraction;
use App\Models\AttractionPackage;
use App\Services\PhotoService;
use Illuminate\Http\RedirectResponse;

class PackageController extends Controller
{
    public function __construct(private PhotoService $photos) {}

    public function store(PackageRequest $request, Attraction $attraction): RedirectResponse
    {
        $attraction->packages()->create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'duration' => $request->input('duration'),
            'description' => $request->input('description'),
        ]);

        return back()->with('success', 'Paket baru berhasil ditambahkan.');
    }

    public function update(PackageRequest $request, AttractionPackage $package): RedirectResponse
    {
        $package->update([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'duration' => $request->input('duration'),
            'description' => $request->input('description'),
        ]);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(AttractionPackage $package): RedirectResponse
    {
        if ($package->attraction->packages()->count() <= 1) {
            return back()->with('error', 'Paket terakhir pada wahana tidak dapat dihapus.');
        }

        if ($package->transactions()->exists()) {
            return back()->with('error', 'Paket yang memiliki riwayat transaksi tidak dapat dihapus.');
        }

        $this->photos->deleteAll($package);
        $package->delete();

        return back()->with('success', 'Paket berhasil dihapus.');
    }
}