<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontLayout extends Component
{
    public $title;
    public $restaurant;
    public $branch;

    /**
     * Create a new component instance.
     */
    public function __construct($title = null)
    {
        $this->title = $title;
        $this->restaurant = request()->route('restaurant');
        $this->branch = request()->route('branch');
        if (!$this->branch && $this->restaurant && ($branchId = \App\Helpers\CurrentBranchId::getBranchId())) {
            $this->branch = $this->restaurant->branches()->where('status', 'active')->find($branchId);
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('layouts.front');
    }
}
