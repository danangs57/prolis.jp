<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;

/**
 * テーブルのようなコンポーネント
 * データと、表示カラムなどを出力
 *
 * @param array $items
 * @param array $columns
 */
class SwitchingForm extends Component
{
    public $className;
    public $name;
    public $label;
    public $value;
    public $required;
    public $disabled;
    public $formData;
    public $isHide;
    public $isReadOnly;
    public $alwaysDisabled;
    public $isUseFormData;
    public $isNotDisabled;
    public $width;
    public $fixedWidth;
    public $placeHolder;

    public function __construct(
        $name,
        $label,
        Request $request,
        $value = null,
        $data = null,
        $disabled = false,
        $isHide = false,
        $isReadOnly = false,
        $alwaysDisabled = false,
        $className = '',
        $placeHolder = '',
        $isUseFormData = false,
        $isNotDisabled = false,
        $width = 0,
        $fixedWidth = 0,
    ) {
        if (!$value && isset($request->formData)) {
            $data = $request->formData;
            $value = \CommonHelper::arrayReturn($data, $name);
        } elseif (!$value) {
            $value = 0;
        }

        $this->className = $className;
        $this->name = $name;
        $this->label = $label;
        $this->value = $value;
        $this->disabled = $disabled;
        $this->isHide = $isHide;
        $this->isReadOnly = $isReadOnly;
        $this->alwaysDisabled = $alwaysDisabled;
        $this->isUseFormData = $isUseFormData;
        $this->isNotDisabled = $isNotDisabled;
        $this->width = $width;
        $this->fixedWidth = $fixedWidth;
        $this->placeHolder = $placeHolder;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.switching-form');
    }
}
