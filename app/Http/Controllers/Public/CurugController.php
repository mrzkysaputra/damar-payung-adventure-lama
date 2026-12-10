<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Curug;
use Illuminate\View\View;

class CurugController extends Controller
{
    public function index(): View
    {
        return view('curug.index', [
            'curugs' => Curug::where('is_active', true)->with('photos')->orderBy('name')->get(),
        ]);
    }

    public function show(Curug $curug): View
    {
        abort_unless($curug->is_active, 404);

        $curug->load('photos');

        $quotas = $curug->quotas()
            ->whereDate('date', '>=', today())
            ->whereDate('date', '<=', today()->addDays(6))
            ->orderBy('date')
            ->get();

        return view('curug.show', compact('curug', 'quotas'));
    }
}
