<?php

namespace App\View\Components\kuliners;

use App\Models\Kuliner;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NasiLiwet extends Component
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
        $data = Kuliner::where('kategori', 'nasi liwet')
            ->orderBy('rating', 'desc')
            ->take(10)
            ->get();
        return view('components.kuliners.nasi-liwet', [
            'kuliners' => $data
        ]);
    }
}