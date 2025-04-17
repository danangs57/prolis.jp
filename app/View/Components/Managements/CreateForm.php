<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

class CreateForm extends Component
{
    /**
     * $requestにデータを挿入し、input formで使い回せるように
     *
     * @return void
     */
    public $route;
    public $head;
    public $fullRoute;

    public function __construct($route, $head, $fullRoute = null)
    {
        $this->route = $route;
        $this->head = $head;
        $this->fullRoute = $fullRoute;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.create-form');
    }
}
