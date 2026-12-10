<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SafetyInfo;
use Illuminate\View\View;

class SafetyController extends Controller
{
    public function index(): View
    {
        return view('safety.index', [
            'groups' => SafetyInfo::orderBy('title')->get()->groupBy('type'),
        ]);
    }
}
