<?php

namespace App\Services;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PhotoService
{
    public function store(Model $model, UploadedFile $file, ?string $caption = null): Photo
    {
        $path = $file->store('photos', 'public');

        return $model->photos()->create([
            'path' => $path,
            'caption' => $caption,
        ]);
    }

    public function delete(Photo $photo): void
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
    }

    public function deleteAll(Model $model): void
    {
        foreach ($model->photos as $photo) {
            $this->delete($photo);
        }
    }
}