<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ReplacesUploads
{
    /**
     * Store the uploaded file for the given field, deleting the file it replaces.
     *
     * Returns the current path unchanged when no new file was uploaded.
     */
    protected function replaceUpload(Request $request, string $field, ?string $currentPath, string $directory, string $disk): ?string
    {
        if (! $request->hasFile($field)) {
            return $currentPath;
        }

        if ($currentPath) {
            Storage::disk($disk)->delete($currentPath);
        }

        return $request->file($field)->store($directory, $disk);
    }
}
