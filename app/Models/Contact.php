<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $casts = [
        'phones' => 'array',
        'social_links' => 'array',
    ];

    protected $fillable = [
        'name',
        'logo',
        'favicon',
        'phones',
        'email',
        'address',
        'location',
        'social_links',
    ];

    public function getLogoAttribute($logo): ?string
    {
        return $this->resolveStorageUrl($logo);
    }

    public function getFaviconAttribute($favicon): ?string
    {
        return $this->resolveStorageUrl($favicon);
    }

    private function resolveStorageUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');
        if (!str_starts_with($clean, 'storage/')) {
            $clean = 'storage/' . $clean;
        }

        return asset($clean);
    }
}
