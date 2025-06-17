<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

class LeftSide extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */

    public function __construct(Request $request) {}

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $me = request()->me;
        $sideList = [];

        $sideList = [];
        return view('components.managements.left-side', compact('sideList', 'me'));
    }
}
