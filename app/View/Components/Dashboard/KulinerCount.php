<?php

namespace App\View\Components\Dashboard;

use App\Models\Kuliner;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class KulinerCount extends Component
{

    public $kategori;
    public $jumlah;

    /**
     * Create a new component instance.
     */
    public function __construct($kategori)
    {
        $this->kategori = $kategori;

        // $total = Kuliner::count();
        $this->jumlah = Kuliner::where('kategori', $kategori)->count();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard.kuliner-count');
    }
}
