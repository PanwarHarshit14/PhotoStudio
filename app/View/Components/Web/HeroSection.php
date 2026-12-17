<?php

namespace App\View\Components\Web;

use App\Models\Hero;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;

class HeroSection extends Component
{
    public ?Hero $hero;

    /**
     * Create a new component instance.
     */
    public function __construct(?Hero $hero = null)
    {
        $this->hero = $hero ?? (Schema::hasTable('heroes') ? Hero::first() : null);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.web.hero-section');
    }
}
