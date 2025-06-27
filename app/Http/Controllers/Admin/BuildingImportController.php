<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingRoomService;
use App\Http\Requests\Managements\BuildingRoom\UpsertRequest;
use App\Services\BuildingService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Http;
use App\Enums\PrefTypeEnum;
use App\Services\OwnerService;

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

class BuildingImportController extends Controller
{
    function get_address_info($address)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY'); // .envに設定
        $url = 'https://maps.googleapis.com/maps/api/geocode/json';

        $response = Http::withOptions([
            'handler' => \GuzzleHttp\HandlerStack::create(new \GuzzleHttp\Handler\StreamHandler()),
        ])->get('https://maps.googleapis.com/maps/api/geocode/json', [
            'address'  => $address,
            'key'      => $apiKey,
            'language' => 'ja',
        ]);

        $data = $response->json();

        if (!empty($data['results'][0])) {
            $components = $data['results'][0]['address_components'];

            $postal = null;
            $prefecture = null;
            $city = null;

            foreach ($components as $comp) {
                if (in_array('postal_code', $comp['types'])) {
                    $postal = $comp['long_name'];
                }
                if (in_array('administrative_area_level_1', $comp['types'])) {
                    $prefecture = $comp['long_name'];
                }
                if (in_array('locality', $comp['types'])) {
                    $city = $comp['long_name'];
                }
            }

            return [
                'postal' => $postal,
                'prefecture' => $prefecture,
                'city' => $city,
            ];
        }

        return null;
    }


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

                if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                    $value = $value->getPlainText();
                }

                $cells[] = $value;
            }
            $rows[] = $cells;
        }
        return $rows;
    }

    public function index()
    {
        return view('admin.building_import.index');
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

                    $postal_code_and_pref = $this->get_address_info($row[11]);
                    $building_create_data = [
                        'name' => $building_name,
                        'postal_code' => $postal_code_and_pref['postal'],
                        'prefecture_type_id' => $postal_code_and_pref['prefecture'] ? PrefTypeEnum::search_label($postal_code_and_pref['prefecture']) : null,
                        'address1' => $row[11],
                        'nearest_station' => $row[12],
                        'built_date' => $row[13] ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[13])->format('Y-m-d') : null,
                        'unit_count' => $row[14],
                        'floor_count' => $row[15],
                        'structure' => $row[16],
                    ];

                    $building = BuildingService::create_data($building_create_data);
                }

                //物件名が違うかったらその時点でBreak
                if ($row[0] != $building_name) {
                    break;
                }
                $postal_code_and_pref = $this->get_address_info($row[10]);

                $owner =  OwnerService::get_data(null, [
                    'name' => $row[3],
                    'address1' => $row[10],
                ]);
                $upsert_data = [
                    'name' => $row[3],
                    'postal_code' => $postal_code_and_pref['postal'],
                    'prefecture_type_id' => $postal_code_and_pref['prefecture'] ? PrefTypeEnum::search_label($postal_code_and_pref['prefecture']) : null,
                    'address1' => $row[10],
                    'home_phone_number' => $row[4],
                    'mobile_phone_number' => $row[9],
                    'employer_name' => $row[5],
                    'employer_phone_number' => $row[6],
                    'employer_memo' => $row[7],
                ];
                if (!$owner) {
                    $owner = OwnerService::create_data($upsert_data);
                } else {
                    OwnerService::update_data($owner->id, $upsert_data);
                    $owner = OwnerService::get_data($owner->id);
                }
                $building_room_create_data = [
                    'building_id' => $building->id,
                    'room_number' => $row[1],
                    'area' => $row[2],
                    'owner_id' => $owner->id,
                    'free_note' => $row[8],
                ];
                BuildingRoomService::create_data($building_room_create_data);
            }
            return redirect()->route('admin.building_room.index')->with('success', '物件情報をインポートしました');
        });
    }
}
