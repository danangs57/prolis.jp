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

        $sideList = [
            [
                'name' => 'ダッシュボード',
                'icon' => 'dashboard', // ダッシュボード
                'routeIs' => 'admin.dashboard',
                'href' => route('admin.dashboard'),
            ],
            [
                'name' => '代理店一覧',
                'icon' => 'business', // ダッシュボード
                'routeIs' => 'admin.agent.*',
                'href' => route('admin.agent.index'),
            ],
            [
                'name' => '商材一覧',
                'icon' => 'inventory_2', // 商材
                'routeIs' => 'admin.item.*',
                'href' => route('admin.item.index'),
            ],
            [
                'name' => 'カテゴリー一覧',
                'icon' => 'category', // カテゴリー
                'routeIs' => 'admin.category.*',
                'href' => route('admin.category.index'),
            ]
        ];
        return view('components.managements.left-side', compact('sideList', 'me'));
    }
}
