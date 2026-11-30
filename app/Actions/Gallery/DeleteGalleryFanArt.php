<?php

namespace App\Actions\Gallery;

use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class DeleteGalleryFanArt
{
    public function __invoke(Gallery $gallery): void
    {
        if (Storage::disk($gallery->disk)->exists($gallery->path)) {
            Storage::disk($gallery->disk)->delete($gallery->path);
        }

        $gallery->delete();
    }
}
