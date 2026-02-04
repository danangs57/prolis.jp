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

        if ($building_room->owner ?? false) {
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
        $query = BuildingRoom::query();

        if ($id) {
            $query->where('id', $id);
        }
        if ($where) {
            $query->where($where);
        }

        return $query
            ->with([
                'building',
                'owner.building_rooms',
                'owners.owner',
                'pastOwners.owner',
                'latestDisplayMemo',
                'latestDisplayMemos',
                'building_room_reminder_not_completed_order_by_reminder_at',
            ])
            ->first();
    }

    /**
     * 部屋詳細画面専用：必要最低限のみ eager load したデータを取得
     */
    public static function get_detail_data($id)
    {
        if (!$id) {
            return null;
        }

        return BuildingRoom::query()
            ->where('id', $id)
            ->with([
                'building',
                'owner',
                'owners.owner',
                'pastOwners.owner',
                'building_room_reminder_not_completed_order_by_reminder_at',
                'building_room_memos_order_by_id_desc',
            ])
            ->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_rooms = new BuildingRoom;

        if ($where) $building_rooms = \ModelHelper::dbSearchAndSort($building_rooms, $where);

        $building_rooms = $building_rooms->with([
            'building',
            'owner.building_rooms',
            'owners.owner',
            'latestDisplayMemo',
            'latestDisplayMemos',
        ]);
        $building_rooms = $is_use_pagination ? $building_rooms->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_rooms->get();

        return $building_rooms;
    }

    public static function get_all_data_by_search($where = null)
    {
        $building_rooms = new BuildingRoom;

        if ($where) $building_rooms = \ModelHelper::dbSearchAndSort($building_rooms, $where);
        // 物件名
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

        // リマインダーがあるもの
        if ($where['etc_searches']['is_reminder'] ?? false) {
            $building_rooms = $building_rooms->whereHas('building_room_reminders_not_completed_order_by_id_desc');
            $building_rooms = $building_rooms->where('charge_admin_id', Auth::guard('admin')->user()->id);
        }
        $building_rooms = $building_rooms->with([
            'building',
            'owner.building_rooms',
            'owners.owner',
            'latestDisplayMemo',
            'latestDisplayMemos',
        ]);

        $building_rooms = $building_rooms
            ->orderByRaw('(SELECT name FROM owners WHERE owners.id = building_rooms.owner_id) ASC')
            ->orderBy('building_rooms.room_number')
            ->paginate(config('const.util.PAGE_NATION_COUNT'));

        return $building_rooms;
    }


    public static function create_data($create_data_row, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $prepared_data = self::prepareAttributes($create_data_row);
        $create_data = \ModelHelper::dbColumFilter($prepared_data, self::TABLE_NAME);
        $building_room = $building_room->create($create_data);
        self::create_search_note_column($building_room->id);
        return $building_room;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $prepared_data = self::prepareAttributes($update_data);
        $update_data = \ModelHelper::dbColumFilter($prepared_data, self::TABLE_NAME);
        $building_room = $building_room::where('id', $id)->update($update_data);
        self::create_search_note_column($id);
        return $building_room;
    }

    private static function prepareAttributes(array $attributes): array
    {
        if (array_key_exists('area', $attributes)) {
            $attributes['area'] = self::sanitizeAreaValue($attributes['area']);
        }

        return $attributes;
    }

    private static function sanitizeAreaValue($value)
    {
        if ($value === null) {
            return null;
        }

        $stringValue = (string) $value;
        $targets = [
            'm2',
            'M2',
            'ｍ2',
            'ｍ２',
            'm２',
            'M２',
            'Ｍ2',
            'Ｍ２',
            'm²',
            'M²',
            'ｍ²',
            'Ｍ²',
            '㎡',
        ];
        $sanitized = str_replace($targets, '', $stringValue);

        return trim($sanitized);
    }

    /**
     * ステータスを変更し履歴を残す
     */
    public static function status_change($id, $status_type_id)
    {
        $normalized_status_type_id = in_array($status_type_id, [null, '', '0', 0], true)
            ? null
            : (int) $status_type_id;

        $building_room = new BuildingRoom;
        $building_room = $building_room::where('id', $id)->update([
            'status_type_id' => $normalized_status_type_id,
        ]);

        $building_room = new BuildingRoom;
        $building_room = $building_room->find($id);
        $building_room->charge_admin_id = Auth::guard('admin')->user()->id;
        $building_room->save();

        $building_room_memo = new BuildingRoomMemo;
        $building_room_memo = $building_room_memo::create([
            'admin_id' => Auth::guard('admin')->user()->id,
            'building_room_id' => $id,
            'status_type_id' => $normalized_status_type_id,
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
