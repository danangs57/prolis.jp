<?php

namespace App\Services;

use App\Models\Building;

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

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $buildings = new Building;

        if ($where) $buildings = \ModelHelper::dbSearchAndSort($buildings, $where);

        //　築年数
        if ($where['etc_searches']['building_start_year'] ?? false) {
            $buildings = $buildings->where('built_date', '>=', $where['etc_searches']['building_start_year']);
        }
        //　築年数
        if ($where['etc_searches']['building_end_year'] ?? false) {
            $buildings = $buildings->where('built_date', '<=', $where['etc_searches']['building_end_year']);
        }

        //　物件名
        if ($where['etc_searches']['free_word'] ?? false) {
            $buildings = $buildings->where(function ($query) use ($where) {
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

    /**
     * 総数カウント
     */
    public static function get_total_count()
    {
        $buildings = new Building;
        return $buildings->count();
    }
}
