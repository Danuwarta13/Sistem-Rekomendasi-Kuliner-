<?php

namespace App\View\Components\kuliners;

use App\Models\Kuliner;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class tengkleng extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $data = Kuliner::where('kategori', 'tengkleng')
            ->orderBy('rating', 'desc')
            ->take(10)
            ->get();
        return view('components.kuliners.tengkleng', [
            'kuliners' => $data
        ]);
    }
}