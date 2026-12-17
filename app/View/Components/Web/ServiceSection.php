<?php

namespace App\View\Components\Web;

use App\Models\Service;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;

class ServiceSection extends Component
{
    public Collection $services;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $records = Schema::hasTable('services')
            ? Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $this->services = $records->isNotEmpty()
            ? $records
            : collect(Service::defaultServices())->map(fn (array $item) => new Service($item));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.web.service-section');
    }
}
