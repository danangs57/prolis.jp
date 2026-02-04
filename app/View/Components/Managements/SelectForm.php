<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

class SelectForm extends Component
{
    public $name;
    public $label;
    public $required;
    public $value;
    public $choices;
    public $multiple;
    public $disabled;
    public $formData;
    public $isSlot;
    public $isHide;
    public $isReadOnly;
    public $isNullOptionAdd;
    public $width;
    public $fixedWidth;
    public $selectType;
    public $selectClass;
    public $optionKeyValues;

    public function __construct(
        $name,
        $label,
        $choices,
        Request $request,
        $required = false,
        $multiple = false,
        $disabled = false,
        $value = null,
        $isSlot = false,
        $isHide = false,
        $isNullOptionAdd = true,
        $width = 0,
        $fixedWidth = 0,
        $isReadOnly = false,
        $selectType = 'db',
        $selectClass = null,
        $optionKeyValues = [],
    ) {
        if (!$value && isset($request->formData)) {
            $data = $request->formData;
            $value = \CommonHelper::arrayReturn($data, $name);
        }
        $this->name = $name;
        $this->label = $label;
        $this->choices = $choices;
        $this->value = $value;
        $this->required = $required;
        $this->multiple = $multiple;
        $this->disabled = $disabled;
        $this->isSlot = $isSlot;
        $this->isHide = $isHide;
        $this->isNullOptionAdd = $isNullOptionAdd;
        $this->width = $width;
        $this->fixedWidth = $fixedWidth;
        $this->isReadOnly = $isReadOnly;
        $this->selectType = $selectType;
        $this->selectClass = $selectClass;
        $this->optionKeyValues = $optionKeyValues;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.select-form');
    }
}
