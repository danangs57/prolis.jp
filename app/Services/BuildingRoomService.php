<?php

namespace App\Services;

use App\Models\BuildingRoom;
use App\Models\BuildingRoomMemo;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class BuildingRoomService
{
    const TABLE_NAME = 'building_rooms';

    /**
     * 検索用メモ欄を作成
     */
    private static function create_search_note_column($building_room_id)
    {
        $building_room = new BuildingRoom;
        $building_room = $building_room->find($building_room_id);
        $search_note = "";
        $columns = Schema::getColumnListing(self::TABLE_NAME); // ←テーブル名を指定

        foreach ($columns as $column) {
            if ($column == 'id' || $column == 'created_at' || $column == 'updated_at' || $column == 'deleted_at') continue;
            $search_note .= $building_room->$column . " ";
        }

        if ($building_room->building) {
            $building = $building_room->building;
            $columns = Schema::getColumnListing('buildings');
            foreach ($columns as $column) {
                if ($column == 'id' || $column == 'created_at' || $column == 'updated_at' || $column == 'deleted_at') continue;
                $search_note .= $building->$column . " ";
            }
        }

        if ($building_room->owner) {
            $owner = $building_room->owner;
            $columns = Schema::getColumnListing('owners');
            foreach ($columns as $column) {
                if ($column == 'id' || $column == 'created_at' || $column == 'updated_at' || $column == 'deleted_at') continue;
                $search_note .= $owner->$column . " ";
            }
        }
        $building_room->search_note = $search_note;
        $building_room->save();

        return $search_note;
    }

    public static function get_data($id, $where = null)
    {
        $building_room = new BuildingRoom;

        if ($id) $building_room = $building_room->where('id', $id);
        if ($where) $building_room = $building_room->where($where);

        return $building_room->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_rooms = new BuildingRoom;

        if ($where) $building_rooms = \ModelHelper::dbSearchAndSort($building_rooms, $where);
        $building_rooms->with('building', 'owner.building_rooms');
        $building_rooms = $is_use_pagination ? $building_rooms->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_rooms->get();

        return $building_rooms;
    }

    public static function get_all_data_by_search($where = null)
    {
        $building_rooms = new BuildingRoom;

        if ($where) $building_rooms = \ModelHelper::dbSearchAndSort($building_rooms, $where);


        //　物件名
        if ($where['etc_searches']['building_name'] ?? false) {
            $building_rooms = $building_rooms->whereHas('building', function ($query) use ($where) {
                $query->where('name', 'like', '%' . $where['etc_searches']['building_name'] . '%');
            });
        }

        // 所有者名
        if ($where['etc_searches']['owner_name'] ?? false) {
            $building_rooms = $building_rooms->whereHas('owner', function ($query) use ($where) {
                $query->where('name', 'like', '%' . $where['etc_searches']['owner_name'] . '%');
            });
        }

        // 所有者電話番号
        if ($where['etc_searches']['owner_phone_number'] ?? false) {
            $building_rooms = $building_rooms->whereHas('owner', function ($query) use ($where) {
                $query->where(function ($query) use ($where) {
                    $query->where('home_phone_number', 'like', '%' . $where['etc_searches']['owner_phone_number'] . '%')
                        ->orWhere('mobile_phone_number', 'like', '%' . $where['etc_searches']['owner_phone_number'] . '%');
                });
            });
        }

        // 所有者郵便番号
        if ($where['etc_searches']['owner_postal_code'] ?? false) {
            $building_rooms = $building_rooms->whereHas('owner', function ($query) use ($where) {
                $query->where('postal_code', 'like', '%' . $where['etc_searches']['owner_postal_code'] . '%');
            });
        }

        // 所有者都道府県
        if ($where['etc_searches']['owner_prefecture_type_id'] ?? false) {
            $building_rooms = $building_rooms->whereHas('owner', function ($query) use ($where) {
                $query->where('prefecture_type_id', $where['etc_searches']['owner_prefecture_type_id']);
            });
        }

        // 所有者住所
        if ($where['etc_searches']['owner_address1'] ?? false) {
            $building_rooms = $building_rooms->whereHas('owner', function ($query) use ($where) {
                $query->where('address1', 'like', '%' . $where['etc_searches']['owner_address1'] . '%');
            });
        }

        // フリーワード
        if ($where['etc_searches']['free_word'] ?? false) {
            $where['etc_searches']['free_word'] = str_replace('　', ' ', $where['etc_searches']['free_word']);
            $search_notes = explode(' ', $where['etc_searches']['free_word']);
            $building_rooms = $building_rooms->where(function ($query) use ($search_notes) {
                foreach ($search_notes as $search_note) {
                    $query->where('search_note', 'like', '%' . $search_note . '%');
                }
            });
        }

        // 築年数
        if ($where['etc_searches']['building_start_year'] ?? false) {
            $building_rooms = $building_rooms->whereHas('building', function ($query) use ($where) {
                $query->where('built_date', '>=', $where['etc_searches']['building_start_year']);
            });
        }

        if ($where['etc_searches']['building_end_year'] ?? false) {
            $building_rooms = $building_rooms->whereHas('building', function ($query) use ($where) {
                $query->where('built_date', '<=', $where['etc_searches']['building_end_year']);
            });
        }

        $building_rooms = $building_rooms->paginate(config('const.util.PAGE_NATION_COUNT'));

        return $building_rooms;
    }


    public static function create_data($create_data_row, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $building_room = $building_room->create($create_data);
        self::create_search_note_column($building_room->id);
        return $building_room;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room = $building_room::where('id', $id)->update($update_data);
        self::create_search_note_column($id);
        return $building_room;
    }

    /**
     * ステータスを変更し履歴を残す
     */
    public static function status_change($id, $status_type_id)
    {
        $building_room = new BuildingRoom;
        $building_room = $building_room::where('id', $id)->update(['status_type_id' => $status_type_id]);

        $building_room_memo = new BuildingRoomMemo;
        $building_room_memo = $building_room_memo::create([
            'admin_id' => Auth::guard('admin')->user()->id,
            'building_room_id' => $id,
            'status_type_id' => $status_type_id,
        ]);

        return $building_room_memo;
    }

    /**
     * 総数カウント
     */
    public static function get_total_count()
    {
        $building_rooms = new BuildingRoom;
        return $building_rooms->count();
    }

    /**
     * 今期の制約数
     */
    public static function get_this_year_contract_count()
    {
        $now = now();
        $start_month = 4;
        $start_year = $now->month >= $start_month ? $now->year : $now->year - 1;

        $start_date = Carbon::create($start_year, $start_month, 1)->startOfDay();
        $end_date   = Carbon::create($start_year + 1, 3, 31)->endOfDay();

        $building_rooms = BuildingRoom::whereIn('status_type_id', [
            \App\Enums\BuildingRoomStatusEnum::AGENCY_CONTRACT->value,
            \App\Enums\BuildingRoomStatusEnum::CONTRACT->value,
        ])->whereBetween('updated_at', [$start_date, $end_date]);
        return $building_rooms->count();
    }
}
