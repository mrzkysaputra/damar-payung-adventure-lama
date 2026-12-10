<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Attraction;
use App\Models\ContactInfo;
use Illuminate\View\View;

class AttractionController extends Controller
{
    public function index(): View
    {
        return view('wahana.index', [
            'attractions' => Attraction::where('is_active', true)->with('packages')->orderBy('name')->get(),
            'contact' => ContactInfo::first(),
        ]);
    }

    public function show(Attraction $attraction): View
    {
        abort_unless($attraction->is_active, 404);

        $attraction->load('packages.photos');

        return view('wahana.show', [
            'attraction' => $attraction,
            'contact' => ContactInfo::first(),
        ]);
    }
}