<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function saveDataUriImage($dataUri, $folder = 'Uploads')
{
    if (empty($dataUri) || !is_string($dataUri) || !str_starts_with($dataUri, 'data:image/')) {
        return null;
    }

    try {
        if (!str_contains($dataUri, ';base64,')) {
            return null;
        }

        [, $encoded] = explode(';base64,', $dataUri, 2);
        $data = base64_decode($encoded, true);

        if ($data === false || $data === '') {
            return null;
        }

        $finfo = finfo_open();
        $mime = finfo_buffer($finfo, $data, FILEINFO_MIME_TYPE);

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/svg+xml' => 'svg',
            'image/x-icon' => 'ico',
            'image/vnd.microsoft.icon' => 'ico',
        ];

        $ext = $extMap[$mime] ?? (explode('/', (string) $mime)[1] ?? 'webp');
        $ext = preg_replace('/[^a-z0-9]/i', '', str_replace('+xml', '', $ext)) ?: 'webp';

        $filename = Str::lower(Str::random(20)) . '.' . $ext;
        $path = trim($folder, '/') . '/' . $filename;

        Storage::disk('public')->put($path, $data);

        return $path;
    } catch (\Throwable $e) {
        Log::error('Image saving failed: ' . $e->getMessage());

        return null;
    }
}

function deletePublicStorageImage(?string $rawPath): void
{
    if (empty($rawPath) || str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
        return;
    }

    $relative = ltrim($rawPath, '/');
    if (str_starts_with($relative, 'storage/')) {
        $relative = substr($relative, strlen('storage/'));
    }

    if ($relative !== '') {
        Storage::disk('public')->delete($relative);
    }
}
