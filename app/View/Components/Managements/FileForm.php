<?php

namespace App\View\Components\Managements;

use Illuminate\View\Component;
use Illuminate\Http\Request;
use App\Models\File;
use App\Services\FileService;


/**
 * テーブルのようなコンポーネント
 * データと、表示カラムなどを出力
 */
class FileForm extends Component
{
    public $name;
    public $label;
    public $value;
    public $file;
    public $isImgView;

    public function __construct(
        $name,
        $label,
        Request $request,
        $value = null,
        $file = null,
        $isImgView = false,
    ) {
        if (!$value && isset($request->formData)) {
            $data = $request->formData;
            $value = \CommonHelper::arrayReturn($data, $name);
        }
        if ($value) {
            $file = FileService::get_data($value);
        }
        $this->file = $file;
        $this->name = $name;
        $this->label = $label;
        $this->value = $value;
        $this->isImgView = $isImgView;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.managements.file-form');
    }
}
