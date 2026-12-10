<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curug;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;

class CurugPhotoController extends Controller
{
    public function store(Request $request, Curug $curug, PhotoService $photos): RedirectResponse
    {
        $request->validate([
            'image' => ['required', File::image()->max('2mb')],
            'caption' => ['nullable', 'max:150'],
        ]);

        $photos->store($curug, $request->file('image'), $request->input('caption'));

        return back()->with('success', 'Foto fasilitas ditambahkan.');
    }

    public function destroy(Photo $photo, PhotoService $photos): RedirectResponse
    {
        abort_unless($photo->photoable_type === Curug::class, 404);

        $photos->delete($photo);

        return back()->with('success', 'Foto dihapus.');
    }
}
