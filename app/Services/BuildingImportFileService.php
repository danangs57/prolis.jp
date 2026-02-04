<?php

namespace App\Services;

use App\Models\BuildingImportFile;

class BuildingImportFileService
{
    const TABLE_NAME = 'building_import_files';

    public static function get_data($id, $where = null)
    {
        $query = BuildingImportFile::query();

        if ($id) {
            $query->where('id', $id);
        }

        if ($where) {
            $query->where($where);
        }

        return $query->first();
    }

    public static function get_by_building_id($building_id)
    {
        return BuildingImportFile::where('building_id', $building_id)->get();
    }

    public static function create_data(array $data)
    {
        $filtered = \ModelHelper::dbColumFilter($data, self::TABLE_NAME);

        return BuildingImportFile::create($filtered);
    }

    public static function update_data($id, array $data)
    {
        $filtered = \ModelHelper::dbColumFilter($data, self::TABLE_NAME);

        return BuildingImportFile::where('id', $id)->update($filtered);
    }

    public static function delete_data($id)
    {
        return BuildingImportFile::where('id', $id)->delete();
    }
}
