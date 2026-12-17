<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    public const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?auto=format&fit=crop&w=1000&q=85';

    protected $fillable = [
        'eyebrow',
        'heading',
        'heading_highlight',
        'description',
        'quote_text',
        'quote_author',
        'metrics',
        'image',
        'image_alt',
        'image_caption',
        'established_text',
    ];

    protected $casts = [
        'metrics' => 'array',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => '01 / About Us',
            'heading' => 'Quiet Precision Meets',
            'heading_highlight' => 'Timeless Editorial Craft.',
            'description' => 'At Lumen Atelier, we believe commercial imagery should carry the calm permanence of a gallery monograph. Whether sculpting natural daylight across ceramic tableware or directing an executive film, our team pairs meticulous technical mastery with effortless visual restraint.',
            'quote_text' => 'Light is not merely illumination—it is the architecture that reveals a brand’s true texture, honesty, and permanence.',
            'quote_author' => '— Clara Vance, Creative Director',
            'metrics' => [
                ['value' => '340', 'suffix' => '+', 'label' => 'Campaigns'],
                ['value' => '85', 'suffix' => '+', 'label' => 'Commercial Brands'],
                ['value' => '8', 'suffix' => '+', 'label' => 'Years Studio Craft'],
            ],
            'image' => self::DEFAULT_IMAGE,
            'image_alt' => 'Photographer working in natural daylight studio',
            'image_caption' => 'North Daylight Loft — Stage A',
            'established_text' => 'Est. 2018',
        ];
    }

    public function getImageAttribute(?string $image): ?string
    {
        if (empty($image)) {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        $clean = ltrim($image, '/');
        if (!str_starts_with($clean, 'storage/')) {
            $clean = 'storage/' . $clean;
        }

        return asset($clean);
    }

    public function imageUrl(): string
    {
        return $this->image ?: self::DEFAULT_IMAGE;
    }

    public function hasCustomImage(): bool
    {
        $raw = $this->getRawOriginal('image');

        return !empty($raw) && $raw !== self::DEFAULT_IMAGE;
    }
}
