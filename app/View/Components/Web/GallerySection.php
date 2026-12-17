<?php

namespace App\View\Components\Web;

use App\Models\Gallery;
use App\Models\Service;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;

class GallerySection extends Component
{
    public Collection $categories;

    public Collection $galleries;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $services = Schema::hasTable('services')
            ? Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $this->categories = $services->isNotEmpty()
            ? $services
            : collect(Service::defaultServices())->map(fn (array $item) => new Service($item));

        if (!Schema::hasTable('galleries') || Gallery::count() === 0) {
            $serviceMap = $this->categories->keyBy('title');

            $this->galleries = collect(Gallery::defaultItems())->map(function (array $item) use ($serviceMap) {
                $matchedService = $serviceMap->get($item['service_title'])
                    ?? new Service(['title' => $item['service_title']]);

                $gallery = new Gallery([
                    'service_id' => $matchedService->id,
                    'title' => $item['title'],
                    'aspect_ratio' => $item['aspect_ratio'],
                    'image' => $item['image'],
                    'camera' => $item['camera'],
                    'lens' => $item['lens'],
                    'lighting' => $item['lighting'],
                    'is_active' => true,
                ]);
                $gallery->setRelation('service', $matchedService);

                return $gallery;
            });

            return;
        }

        $this->galleries = Gallery::with('service')
            ->where('is_active', true)
            ->whereHas('service', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.web.gallery-section');
    }
}
