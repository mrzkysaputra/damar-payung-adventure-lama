<?php

namespace App\Services;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoService
{
    /** Simpan satu foto untuk model yang punya relasi photos() (Curug / AttractionPackage). */
    public function store(Model $owner, UploadedFile $file, ?string $caption = null): Photo
    {
        $path = $file->store('photos/'.Str::kebab(class_basename($owner)), 'public');

        return $owner->photos()->create(['path' => $path, 'caption' => $caption]);
    }

    public function delete(Photo $photo): void
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
    }

    /** Hapus semua foto milik sebuah model (dipakai saat model dihapus). */
    public function deleteAll(Model $owner): void
    {
        foreach ($owner->photos as $photo) {
            $this->delete($photo);
        }
    }
}
