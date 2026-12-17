<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    public const ASPECT_RATIOS = [
        '4:5' => [
            'label' => '4:5 Portrait',
            'description' => 'Editorial monograph frame',
            'css' => 'aspect-[4/5]',
            'ratio' => 0.8,
        ],
        '1:1' => [
            'label' => '1:1 Square',
            'description' => 'Balanced gallery tile',
            'css' => 'aspect-square',
            'ratio' => 1.0,
        ],
        '3:4' => [
            'label' => '3:4 Classic',
            'description' => 'Traditional print portrait',
            'css' => 'aspect-[3/4]',
            'ratio' => 0.75,
        ],
        '4:3' => [
            'label' => '4:3 Landscape',
            'description' => 'Standard editorial horizontal',
            'css' => 'aspect-[4/3]',
            'ratio' => 4 / 3,
        ],
        '16:9' => [
            'label' => '16:9 Cinema',
            'description' => 'Widescreen motion still',
            'css' => 'aspect-[16/9]',
            'ratio' => 16 / 9,
        ],
        '9:16' => [
            'label' => '9:16 Story',
            'description' => 'Vertical reel showcase',
            'css' => 'aspect-[9/16]',
            'ratio' => 9 / 16,
        ],
        'original' => [
            'label' => 'Original Ratio',
            'description' => 'Preserve natural image dimensions',
            'css' => '',
            'ratio' => null,
        ],
    ];

    protected $fillable = [
        'service_id',
        'title',
        'image',
        'aspect_ratio',
        'camera',
        'lens',
        'lighting',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function aspectRatioKeys(): array
    {
        return array_keys(self::ASPECT_RATIOS);
    }

    public static function defaultItems(): array
    {
        return [
            [
                'service_title' => 'Product Shoot',
                'title' => 'Botanical Serum Study',
                'aspect_ratio' => '16:9',
                'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=1400&q=85',
                'camera' => 'Phase One XF IQ4 150MP',
                'lens' => 'Schneider 120mm Macro',
                'lighting' => 'Natural Daylight + White Bounce',
            ],
            [
                'service_title' => 'Product Shoot',
                'title' => 'Sculptural Ceramic Vessel',
                'aspect_ratio' => '4:5',
                'image' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'Hasselblad X2D 100C',
                'lens' => 'XCD 90mm f/2.5V',
                'lighting' => 'Profoto Pro-11 Softbox',
            ],
            [
                'service_title' => 'Company Shoot',
                'title' => 'Atelier Architecture HQ',
                'aspect_ratio' => '4:3',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'Canon EOS R5',
                'lens' => 'TS-E 24mm f/3.5L Tilt-Shift',
                'lighting' => 'Ambient Architectural Fill',
            ],
            [
                'service_title' => 'Video Making',
                'title' => 'Autumn Maison Cinema Reel',
                'aspect_ratio' => '16:9',
                'image' => 'https://images.unsplash.com/photo-1585675100414-add2e465a136?auto=format&fit=crop&w=1400&q=85',
                'camera' => 'RED V-Raptor 8K VV',
                'lens' => 'Cooke Anamorphic 50mm',
                'lighting' => 'ARRI Orbiter + Diffusion Frame',
            ],
            [
                'service_title' => 'Full Campaign',
                'title' => 'Linen & Light Portrait',
                'aspect_ratio' => '3:4',
                'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'Leica SL2-S',
                'lens' => 'APO-Summicron 50mm',
                'lighting' => 'North Window Natural Light',
            ],
            [
                'service_title' => 'Company Shoot',
                'title' => 'Founder Executive Monograph',
                'aspect_ratio' => '1:1',
                'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'Sony Alpha 1',
                'lens' => 'FE 85mm f/1.4 GM',
                'lighting' => 'Profoto Pro-11 Umbrella Deep',
            ],
            [
                'service_title' => 'Product Shoot',
                'title' => 'Perfumery Glass Refraction',
                'aspect_ratio' => '4:5',
                'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'Phase One XF IQ4 150MP',
                'lens' => '80mm LS f/2.8',
                'lighting' => 'Hard Sunlight + Scrim',
            ],
            [
                'service_title' => 'Video Making',
                'title' => 'Commercial Motion Set',
                'aspect_ratio' => '4:3',
                'image' => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1000&q=85',
                'camera' => 'ARRI Alexa Mini LF',
                'lens' => 'Zeiss Supreme Prime 35mm',
                'lighting' => 'Aputure 1200d Daylight',
            ],
            [
                'service_title' => 'Full Campaign',
                'title' => 'Minimalist Couture Lookbook',
                'aspect_ratio' => '4:5',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1400&q=85',
                'camera' => 'Hasselblad H6D-100c',
                'lens' => 'HC 100mm f/2.2',
                'lighting' => 'Profoto Pro-11 + V-Flats',
            ],
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function getImageAttribute(?string $image): ?string
    {
        if (empty($image)) {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        if (str_starts_with($image, 'storage/') || str_starts_with($image, '/storage/')) {
            return asset(ltrim($image, '/'));
        }

        return asset('storage/' . ltrim($image, '/'));
    }

    public function imageUrl(): string
    {
        return $this->image ?: Service::DEFAULT_IMAGE;
    }

    public function aspectRatioClass(): string
    {
        $ratio = $this->aspect_ratio ?: '4:5';

        return self::ASPECT_RATIOS[$ratio]['css'] ?? 'aspect-[4/5]';
    }

    public function aspectRatioLabel(): string
    {
        $ratio = $this->aspect_ratio ?: '4:5';

        return self::ASPECT_RATIOS[$ratio]['label'] ?? $ratio;
    }
}
