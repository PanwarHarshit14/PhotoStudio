<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Seed curated gallery artworks linked to studio service categories.
     */
    public function run(): void
    {
        if (Service::count() === 0) {
            foreach (Service::defaultServices() as $serviceData) {
                Service::firstOrCreate(
                    ['title' => $serviceData['title']],
                    $serviceData
                );
            }
        }

        $servicesByTitle = Service::orderBy('sort_order')->orderBy('id')->get()->keyBy('title');
        $fallbackService = $servicesByTitle->first();

        if (!$fallbackService) {
            return;
        }

        foreach (Gallery::defaultItems() as $index => $item) {
            $service = $servicesByTitle->get($item['service_title']) ?? $fallbackService;

            Gallery::updateOrCreate(
                [
                    'service_id' => $service->id,
                    'title' => $item['title'],
                ],
                [
                    'image' => $item['image'],
                    'aspect_ratio' => $item['aspect_ratio'],
                    'camera' => $item['camera'],
                    'lens' => $item['lens'],
                    'lighting' => $item['lighting'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
