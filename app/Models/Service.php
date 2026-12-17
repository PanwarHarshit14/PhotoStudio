<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    public const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1615397349754-cfa2066a298e?auto=format&fit=crop&w=900&q=85';

    protected $fillable = [
        'title',
        'subtitle',
        'short_description',
        'details',
        'features',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public static function defaultServices(): array
    {
        return [
            [
                'title' => 'Product Shoot',
                'subtitle' => 'Stills & Still Life',
                'short_description' => 'Sculptural tabletop, cosmetic, horology, and e-commerce photography engineered for tactile clarity and conversion.',
                'details' => "Our Product Shoot production covers creative moodboarding, bespoke surface and prop sourcing, tethered 150MP medium-format capture, and precision 16-bit color retouching.\n\nEach commission is tailored for both editorial hero campaigns and crisp e-commerce catalog grids, ensuring consistent lighting, true-to-life material textures, and ready-to-publish aspect crops.",
                'features' => [
                    'Art-directed prop & architectural set styling',
                    'Clean e-commerce catalog & hero campaign packs',
                    '16-bit color calibration & fine retouching',
                ],
                'image' => 'https://images.unsplash.com/photo-1615397349754-cfa2066a298e?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Company Shoot',
                'subtitle' => 'Corporate & Space',
                'short_description' => 'Refined executive portraiture, architectural headquarters documentation, and authentic workplace culture libraries.',
                'details' => "Designed for leadership teams, architectural studios, and modern brands, our Company Shoot service documents your people and spaces with natural editorial calm.\n\nWe coordinate an unobtrusive on-location call sheet with tethered portrait review on set, delivering press-ready executive headshots, environmental portraits, and cohesive brand culture selects.",
                'features' => [
                    'Editorial C-Suite & leadership portraits',
                    'Architectural interiors & brand culture imagery',
                    'Press-ready selects & annual report licensing',
                ],
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Video Making',
                'subtitle' => '4K / 8K Motion',
                'short_description' => 'End-to-end commercial films, brand documentaries, and high-speed product reels graded with cinema precision.',
                'details' => "From concept treatment and storyboarding to cinema-grade capture and bespoke sound design, our Video Making team produces luminous motion campaigns.\n\nEvery production includes 4K/8K color grading and multi-aspect master deliveries (16:9 widescreen, 9:16 vertical, and 4:5 editorial social cuts) ready for launch.",
                'features' => [
                    '4K / 8K brand films & commercial spots',
                    'Slow-motion product reels & sound design',
                    'Multi-aspect masters (16:9, 9:16 & 4:5)',
                ],
                'image' => 'https://images.unsplash.com/photo-1579566346927-c68383817a25?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Full Campaign',
                'subtitle' => 'End-to-End Production',
                'short_description' => 'Integrated photography, cinema direction, and art-directed campaign assets unified for brand launches.',
                'details' => "Our flagship Full Campaign production unites still photography, 8K motion reels, set architecture, and post-production under a single creative direction.\n\nIdeal for seasonal brand launches and multi-channel rollouts, we manage casting, location or daylight loft staging, prop styling, and coordinated delivery across print, web, and social aspect ratios.",
                'features' => [
                    'Unified stills & motion creative direction',
                    'Full-service casting, styling & set design',
                    'Multi-channel print, web & social deliverables',
                ],
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=85',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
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
}
