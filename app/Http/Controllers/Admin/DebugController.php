<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Services\BuildingImportService;

class DebugController extends Controller
{
    public function __construct() {}

    /**
     * 物件インポート画面の表示
     */
    public function postal_code_insert()
    {
        $buildings = Building::whereNull('postal_code')->whereNotNull('address1')->get();
        dd($buildings->count());
        $buildings->each(function ($building) {
            $res = BuildingImportService::get_address_info($building->address1);
            $prefecture_type_id = BuildingImportService::resolvePrefectureTypeId($res['prefecture'] ?? null);
            $postal_code = $res['postal'] ?? null;
            $building->prefecture_type_id = $prefecture_type_id;
            $building->postal_code = $postal_code;
            $building->save();
            var_dump($building->name);
        });
        dd($buildings);
        // 管理画面の物件インポートページビューを返す
        return view('admin.building_import.index');
    }
}
