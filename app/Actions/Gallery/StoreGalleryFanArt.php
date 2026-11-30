<?php

namespace App\Actions\Gallery;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class StoreGalleryFanArt
{
    public function __invoke(User $user, UploadedFile $image, string $title): Gallery
    {
        $disk = 'public';
        $path = $image->store('galleries', $disk);

        return Gallery::query()->create([
            'user_id' => $user->id,
            'disk' => $disk,
            'path' => $path,
            'original_name' => $image->getClientOriginalName(),
            'title' => $title,
            'mime_type' => $image->getMimeType(),
            'size' => $image->getSize(),
        ]);
    }
}
