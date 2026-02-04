<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Models\BuildingRoom;

class AdminService
{
    const TABLE_NAME = 'admins';

    public static function get_data($id, $where = null)
    {
        $admin = new Admin;

        if ($id) $admin = $admin->where('id', $id);
        if ($where) $admin = $admin->where($where);

        return $admin->first();
    }
    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $admins = new Admin;

        if ($where) $admins = \ModelHelper::dbSearchAndSort($admins, $where);
        $admins = $is_use_pagination ? $admins->paginate(config('const.util.PAGE_NATION_COUNT')) : $admins->get();

        return $admins;
    }
    public static function create_data($create_data_row, $update_columns = [])
    {
        $admin = new Admin;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        if (array_key_exists('is_enabled', $create_data)) {
            $create_data['is_enabled'] = (int) $create_data['is_enabled'];
        } else {
            $create_data['is_enabled'] = 1;
        }
        if (array_key_exists('is_hidden', $create_data)) {
            $create_data['is_hidden'] = (int) $create_data['is_hidden'];
        } else {
            $create_data['is_hidden'] = 0;
        }
        if (array_key_exists('icon_path', $create_data) && empty($create_data['icon_path'])) {
            $create_data['icon_path'] = null;
        }
        $create_data['password'] = Hash::make($create_data['password']);
        $admin = $admin->create($create_data);
        return $admin;
    }
    public static function update_data($id, $update_data, $update_columns = [])
    {
        $admin = new Admin;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        if (array_key_exists('is_enabled', $update_data)) {
            $update_data['is_enabled'] = (int) $update_data['is_enabled'];
        }
        if (array_key_exists('is_hidden', $update_data)) {
            $update_data['is_hidden'] = (int) $update_data['is_hidden'];
        }
        if (empty($update_data['password'])) {
            unset($update_data['password']);
        } else {
            $update_data['password'] = Hash::make($update_data['password']);
        }
        if (array_key_exists('icon_path', $update_data) && empty($update_data['icon_path'])) {
            $update_data['icon_path'] = null;
        }
        $admin = $admin::where('id', $id)->update($update_data);

        return $admin;
    }
    /**
     * 最初にミスした時間を確認して、15分経っていたらリセット
     *
     */
    public static function check_password_miss_time($id)
    {
        $admin = Admin::find($id);
        if (!$admin->password_miss_first_at || $admin->password_miss_first_at < now()->subMinutes(15)) {
            $admin->password_miss_count = 0;
            $admin->password_miss_first_at = now();
        }
        $admin->save();
        return $admin;
    }

    /**
     * ミス回数を増やす
     */
    public static function increase_password_miss_count($id)
    {
        $admin = Admin::find($id);
        $admin->password_miss_count++;
        $admin->save();
        return $admin;
    }

    /**
     * ミス回数をチェックして5回以上でロック
     */
    public static function check_password_miss_count($id)
    {
        $admin = Admin::find($id);
        if ($admin->password_miss_count >= 5) {
            $admin->is_account_locked = true;
        }
        $admin->save();
        return $admin;
    }

    /**
     * 事務局のemailとpersonal_emailにメール送信
     */
    public static function send_mail_to_admins($mail)
    {
        $admins = Admin::all();
        foreach ($admins as $admin) {
            // メール送信（事務局メール）
            Mail::to($admin->email)->send(clone $mail);

            // 個人メールがある場合
            if ($admin->personal_email) {
                Mail::to($admin->personal_email)->send(clone $mail);
            }
        }
    }

    public static function get_contract_ranking()
    {
        // 「今月」にしたい場合、月初〜月末の範囲で絞る必要があります
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        return BuildingRoom::select('charge_admin_id', DB::raw('COUNT(*) as contract_count'))
            ->whereIn('status_type_id', [
                \App\Enums\BuildingRoomStatusEnum::AGENCY_CONTRACT->value,
                \App\Enums\BuildingRoomStatusEnum::CONTRACT->value,
            ])
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->whereNotNull('charge_admin_id')
            ->whereHas('admin', function ($query) {
                $query->where('is_hidden', false);
            })
            ->groupBy('charge_admin_id')
            ->orderByDesc('contract_count')
            ->with('admin') // admin名なども取得したい場合
            ->limit(5)
            ->get();
    }
}
