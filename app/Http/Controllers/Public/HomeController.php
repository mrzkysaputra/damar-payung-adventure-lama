<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Versi sementara (Tahap 4): tanpa data dari modul teman.
    // Akan diganti beranda pengunjung sesuai desain Figma.
    public function index(): View
    {
        return view('home');
    }
}
