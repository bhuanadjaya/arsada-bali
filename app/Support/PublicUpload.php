<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Stores/replaces/removes files on the public disk for admin forms. */
class PublicUpload
{
    /**
     * Returns the path to keep: the new upload, null when removed, or the old path unchanged.
     */
    public static function replace(?UploadedFile $file, ?string $oldPath, string $directory, bool $remove = false): ?string
    {
        if ($file) {
            $path = $file->store($directory, 'public');
            self::delete($oldPath);

            return $path;
        }

        if ($remove) {
            self::delete($oldPath);

            return null;
        }

        return $oldPath;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
