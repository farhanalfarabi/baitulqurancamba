<?php

namespace App\View\Components;

use App\Models\Pengumuman;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class TopBanner extends Component
{
    public Collection $items;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->items = Pengumuman::aktif()->orderBy('created_at', 'desc')->pluck('isi');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.top-banner');
    }
}
