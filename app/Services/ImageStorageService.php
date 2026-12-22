<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorageService
{
    /**
     * Store an uploaded image on the public disk.
     */
    public function store(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        $this->delete($oldPath);

        return $file->store($folder, 'public');
    }

    /**
     * Delete a previously stored image.
     */
    public function delete(?string $path): void
    {
        if (blank($path) || str_starts_with($path, '/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
