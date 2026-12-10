<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContactInfo;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact', [
            'contact' => ContactInfo::first(),
            'clients' => Client::orderBy('name')->get(),
        ]);
    }
}