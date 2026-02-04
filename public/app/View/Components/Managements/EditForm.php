<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

class EditForm extends Component
{
    /**
     * $requestにデータを挿入し、input formで使い回せるように
     *
     * @return void
     */
    public $modelData;
    public $route;
    public $head;
    public $fullRoute;
    public $isUpdateButton = true;
    public $isBackButton = true;
    public function __construct($data, $route, $head, Request $request, $fullRoute = null, $isUpdateButton = true, $isBackButton = true)
    {
        $request->formData = $data;
        $this->route = $route;
        $this->modelData = $data;
        $this->head = $head;
        $this->fullRoute = $fullRoute;
        $this->isUpdateButton = $isUpdateButton;
        $this->isBackButton = $isBackButton;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.edit-form');
    }
}
