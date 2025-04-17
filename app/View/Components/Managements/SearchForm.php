<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

class SearchForm extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $data;
    public $isHead;

    public function __construct(Request $request, $data = null, $isHead = false,)
    {
        $request->formData = $data;
        $this->isHead = $isHead;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.search-form');
    }
}
