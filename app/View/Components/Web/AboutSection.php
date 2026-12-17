<?php

namespace App\View\Components\Web;

use App\Models\About;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Component;

class AboutSection extends Component
{
    public ?About $about;

    /**
     * Create a new component instance.
     */
    public function __construct(?About $about = null)
    {
        $this->about = $about ?? (Schema::hasTable('abouts') ? About::first() : null);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.web.about-section');
    }
}
