<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    public const DEFAULT_PRIMARY_IMAGE = 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=85';

    public const DEFAULT_SECONDARY_IMAGE = 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=85';

    protected $fillable = [
        'eyebrow',
        'heading',
        'heading_highlight',
        'description',
        'primary_cta_text',
        'primary_cta_link',
        'secondary_cta_text',
        'secondary_cta_link',
        'highlights',
        'primary_image',
        'primary_image_alt',
        'badge_text',
        'secondary_image',
        'secondary_image_alt',
        'secondary_label',
        'secondary_caption',
    ];

    protected $casts = [
        'highlights' => 'array',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => 'Commercial Photography & Film Studio',
            'heading' => 'Visual Stories Crafted in',
            'heading_highlight' => 'Pure Light.',
            'description' => 'A fine-art commercial production house creating luminous product campaigns, architectural corporate portraits, and serene cinema for modern luxury labels.',
            'primary_cta_text' => 'Explore Collection',
            'primary_cta_link' => '#collection',
            'secondary_cta_text' => 'Our Services',
            'secondary_cta_link' => '#services',
            'highlights' => [
                ['label' => 'Capture', 'value' => '150MP Medium'],
                ['label' => 'Motion', 'value' => '8K Cinema RAW'],
                ['label' => 'Studio', 'value' => 'Daylight Loft'],
            ],
            'primary_image' => self::DEFAULT_PRIMARY_IMAGE,
            'primary_image_alt' => 'Luminous Editorial Interior & Product Studio',
            'badge_text' => 'Selected Works 2026',
            'secondary_image' => self::DEFAULT_SECONDARY_IMAGE,
            'secondary_image_alt' => 'Editorial Cosmetics Product Still Life',
            'secondary_label' => 'Still Life No. 14',
            'secondary_caption' => 'Maison Sol',
        ];
    }

    public function getPrimaryImageAttribute(?string $image): ?string
    {
        return $this->formatStoredImage($image);
    }

    public function getSecondaryImageAttribute(?string $image): ?string
    {
        return $this->formatStoredImage($image);
    }

    public function primaryImageUrl(): string
    {
        return $this->primary_image ?: self::DEFAULT_PRIMARY_IMAGE;
    }

    public function secondaryImageUrl(): string
    {
        return $this->secondary_image ?: self::DEFAULT_SECONDARY_IMAGE;
    }

    public function hasCustomPrimaryImage(): bool
    {
        $raw = $this->getRawOriginal('primary_image');

        return !empty($raw) && $raw !== self::DEFAULT_PRIMARY_IMAGE;
    }

    public function hasCustomSecondaryImage(): bool
    {
        $raw = $this->getRawOriginal('secondary_image');

        return !empty($raw) && $raw !== self::DEFAULT_SECONDARY_IMAGE;
    }

    private function formatStoredImage(?string $path): ?string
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
