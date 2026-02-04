<?php

namespace App\Services;

use App\Models\Building;
use App\Models\BuildingRoom;
use App\Models\BuildingRoomMemo;
use App\Models\BuildingRoomOwner;
use App\Models\BuildingRoomReminder;
use App\Models\BuildingImportFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BuildingService
{
    const TABLE_NAME = 'buildings';

    public static function get_data($id, $where = null)
    {
        $building = new Building;

        if ($id) $building = $building->where('id', $id);
        if ($where) $building = $building->where($where);

        return $building->first();
    }

    public static function get_detail_with_relations($id)
    {
        if (!$id) {
            return null;
        }

        return Building::with([
            'building_rooms.owner',
            'building_rooms.charge_admin',
            'building_rooms.owners.owner',
            'import_files',
        ])->find($id);
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $buildings = new Building;
        if ($where) $buildings = \ModelHelper::dbSearchAndSort($buildings, $where);
        //　築年数
        if ($where['etc_searches']['building_start_year'] ?? false) {
            $buildings = $buildings->whereYear('built_date', '>=', $where['etc_searches']['building_start_year']);
        }
        //　築年数
        if ($where['etc_searches']['building_end_year'] ?? false) {
            $buildings = $buildings->whereYear('built_date', '<=', $where['etc_searches']['building_end_year']);
        }

        //　物件名
        if ($where['etc_searches']['free_word'] ?? false) {
            $buildings = $buildings->whereHas('building_rooms', function ($query) use ($where) {
                $query->where('search_note', 'like', '%' . $where['etc_searches']['free_word'] . '%');
            });
        }


        $buildings = $is_use_pagination ? $buildings->paginate(config('const.util.PAGE_NATION_COUNT')) : $buildings->get();

        return $buildings;
    }

    public static function create_data($create_data_row, $update_columns = [])
    {
        $building = new Building;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $building = $building->create($create_data);
        return $building;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building = new Building;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building = $building::where('id', $id)->update($update_data);

        return $building;
    }

    public static function delete_data($id): bool
    {
        if (!$id) {
            return false;
        }

        /** @var \App\Models\Building|null $building */
        $building = Building::find($id);

        if (!$building) {
            return false;
        }

        return (bool) DB::transaction(function () use ($building) {
            $roomIds = BuildingRoom::where('building_id', $building->id)->pluck('id');

            if ($roomIds->isNotEmpty()) {
                BuildingRoomMemo::whereIn('building_room_id', $roomIds)->delete();
                BuildingRoomReminder::whereIn('building_room_id', $roomIds)->delete();
                BuildingRoomOwner::whereIn('building_room_id', $roomIds)->delete();
                BuildingRoom::whereIn('id', $roomIds)->delete();
            }

            $importFiles = BuildingImportFile::where('building_id', $building->id)->get();
            if ($importFiles->isNotEmpty()) {
                $disk = Storage::disk('public');
                foreach ($importFiles as $importFile) {
                    if ($importFile->stored_file_path && $disk->exists($importFile->stored_file_path)) {
                        $disk->delete($importFile->stored_file_path);
                    }
                    $importFile->delete();
                }
            }

            return $building->delete();
        });
    }

    /**
     * 総数カウント
     */
    public static function get_total_count()
    {
        $buildings = new Building;
        return $buildings->count();
    }
}
