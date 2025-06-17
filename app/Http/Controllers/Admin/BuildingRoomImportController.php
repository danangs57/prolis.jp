<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingRoomService;
use App\Http\Requests\Managements\BuildingRoom\UpsertRequest;
use App\Services\BuildingService;
use PhpOffice\PhpSpreadsheet\IOFactory;

// 0 => "物件名"
// 1 => "号室"
// 2 => "㎡数"
// 3 => "所有者"
// 4 => "自宅番号"
// 5 => "勤務先"
// 6 => "勤務先番号"
// 7 => "勤務先メモ"
// 8 => "メモ"
// 9 => "本人携帯"
// 10 => "所有者住所"
// 11 => "物件住所"
// 12 => "最寄駅"
// 13 => "築年数"
// 14 => "戸数"
// 15 => "規模"
// 16 => "構造"

class BuildingRoomImportController extends Controller
{

    //importファイル読み込み
    private function read_import_file($file)
    {
        $spreadsheet = IOFactory::load($file);
        $worksheet = $spreadsheet->getActiveSheet();

        $rows = [];
        foreach ($worksheet->getRowIterator() as $rowIndex => $row) {
            $cells = [];
            foreach ($row->getCellIterator() as $cell) {
                $value = $cell->getValue();

                // RichTextだったらプレーンテキストに変換
                if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                    $value = $value->getPlainText();
                }

                $cells[] = $value;
            }
            $rows[] = $cells;
        }
        return $rows;
    }

    public function import(Request $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            // ファイルを読み込む
            $file = $request->file('import_file')->getPathname();

            $rows = $this->read_import_file($file);
            //
            $is_loop = false;
            $building_name = null;
            foreach ($rows as $index => $row) {
                //0->物件名,3->所有者が入っていたらヘッダー行とみなし、次の行をデータとして扱う
                if ($row[0] == '物件名' && strpos($row[3], '所有者') !== false) {
                    $is_loop = true;
                    continue;
                }
                if (!$is_loop) continue;
                if (!$building_name) {
                    $building_name = $row[0];
                    $building_create_data = [
                        'name' => $building_name,
                        'address1' => $row[11],
                        'nearest_station' => $row[12],
                        'built_date' => $row[13],
                        'unit_count' => $row[14],
                        'floor_count' => $row[15],
                        'structure' => $row[15],
                    ];
                    $building = BuildingService::create_data($building_create_data);
                }

                //物件名が違うかったらその時点でBreak
                if ($row[0] != $building_name) {
                    break;
                }
                $building_room_create_data = [
                    'building_id' => $building->id,
                    'room_number' => $row[1],
                    'area' => $row[2],
                    'owner_name' => $row[3],
                    'owner_home_phone_number' => $row[4],
                    'owner_employer_name' => $row[5],
                    'owner_employer_phone_number' => $row[6],
                    'owner_employer_memo' => $row[7],
                    'free_note' => $row[8],
                    'owner_mobile_phone_number' => $row[9],
                    'owner_address1' => $row[10],
                ];
                BuildingRoomService::create_data($building_room_create_data);
            }
        });
    }
}
