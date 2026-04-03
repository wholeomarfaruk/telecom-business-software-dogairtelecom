<?php

use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('file_path')) {
    /**
     * Resolve media URL from a file id or storage path.
     */
    function file_path(mixed $value): string
    {
        if (blank($value)) {
            return '';
        }

        if (is_array($value)) {
            $value = $value['path'] ?? $value['id'] ?? null;
        }

        if (blank($value)) {
            return '';
        }

        if (is_numeric($value)) {
            static $cache = [];

            $fileId = (int) $value;

            if (! array_key_exists($fileId, $cache)) {
                $file = File::with('items')->find($fileId);
                $cache[$fileId] = $file?->items
                    ?->firstWhere('type', 'original')
                    ?->path ?? $file?->items?->first()?->path;
            }

            $resolvedPath = $cache[$fileId] ?? null;

            return $resolvedPath ? Storage::disk('public')->url($resolvedPath) : '';
        }

        $path = (string) $value;

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, '/storage/')) {
            return asset(ltrim($path, '/'));
        }

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
