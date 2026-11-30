<?php

namespace App\Actions\Gallery;

use App\Models\Gallery;

class UpdateGalleryFanArt
{
    public function __invoke(Gallery $gallery, string $title): Gallery
    {
        $gallery->update([
            'title' => $title,
        ]);

        return $gallery->refresh();
    }
}
