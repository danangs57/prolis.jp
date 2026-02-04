<?php

namespace App\Models;

use App\Enums\RoleTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'admins';

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_sale_passed_to_parent' => 'boolean',
        'is_enabled' => 'boolean',
        'is_hidden' => 'boolean',
        'last_active_at' => 'datetime',
        'last_heartbeat_at' => 'datetime',
        'is_inactivity_timed_out' => 'boolean',
        'is_heartbeat_timed_out' => 'boolean',
    ];

    /**
     * 営業担当物件の部屋一覧。
     * ダッシュボードや担当案件集計で使用。
     */
    public function building_rooms()
    {
        return $this->hasMany(BuildingRoom::class, 'charge_admin_id');
    }

    /**
     * 営業ステータス単位の担当件数を返すヘルパー。
     * ダッシュボードの商談状況カードで利用。
     */
    public function building_rooms_count($status_type)
    {
        return $this->building_rooms()->where('status_type_id', $status_type)->count();
    }

    public function getRoleTypeLabelAttribute()
    {
        return RoleTypeEnum::from($this->role_type_id)->label();
    }

    public function getPositionTypeLabelAttribute()
    {
        return \App\Enums\AdminPositionTypeEnum::from($this->position_type_id)->label();
    }

    public function getEmploymentTypeLabelAttribute()
    {
        return \App\Enums\AdminEmploymentTypeEnum::from($this->employment_type_id)->label();
    }

    /**
     * ログイン履歴とのリレーション。
     * スタッフ編集画面・ログタブで参照。
     */
    public function loginLogs()
    {
        return $this->hasMany(AdminLoginLog::class);
    }

    /**
     * 最新ログイン履歴を1件だけ取得。
     * ダッシュボードのステータス表示で利用予定。
     */
    public function latestLoginLog()
    {
        return $this->hasOne(AdminLoginLog::class)->latestOfMany();
    }

    /**
     * 売上入力データとのリレーション。
     * スタッフ画面の売上管理タブで使用。
     */
    public function monthlySales()
    {
        return $this->hasMany(AdminMonthlySale::class);
    }

    /**
     * マスター管理者判定。
     * スタッフ編集や売上管理などの最高権限ガードで利用。
     */
    public function isManager(): bool
    {
        return $this->role_type_id == RoleTypeEnum::MANAGER->value;
    }

    /**
     * サブ管理者判定。
     * 物件取込などの共有管理権限チェックで利用。
     */
    public function isSubManager(): bool
    {
        return $this->role_type_id == RoleTypeEnum::SUB_MANAGER->value;
    }

    /**
     * リーダー権限判定。
     * 担当者セレクトなど一部機能の開放範囲で使用。
     */
    public function isLeader(): bool
    {
        return $this->role_type_id == RoleTypeEnum::LEADER->value;
    }

    /**
     * 一般権限判定。
     * 閲覧専用画面の制御時に使用。
     */
    public function isGeneral(): bool
    {
        return $this->role_type_id === RoleTypeEnum::GENERAL->value;
    }

    /**
     * 物件取込画面へアクセスできるか。
     */
    public function canBuildingImport(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }

    /**
     * 分譲時パンフなど建物資料をアップロードできるか。
     */
    public function canUploadBrochure(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }

    /**
     * ダッシュボードで担当者セレクタを操作できるか。
     */
    public function canSelectChargeAdmin(): bool
    {
        return $this->isManager() || $this->isSubManager() || $this->isLeader();
    }

    /**
     * スタッフの新規作成・編集が可能か。
     */
    public function canManageStaff(): bool
    {
        return $this->isManager();
    }

    /**
     * 一般権限のスタッフを新規作成できるか。
     */
    public function canCreateGeneralStaff(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }

    /**
     * スタッフのログイン履歴タブを閲覧できるか。
     */
    public function canViewStaffLogs(): bool
    {
        return $this->isManager();
    }

    /**
     * スタッフ売上管理タブを閲覧できるか。
     */
    public function canViewStaffSales(): bool
    {
        return $this->isManager();
    }

    /**
     * スタッフ成約件数タブを閲覧できるか。
     */
    public function canViewStaffContracts(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }

    /**
     * スタッフ成約件数を編集できるか。
     */
    public function canManageContracts(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }

    /**
     * スタッフの表示・非表示を切り替えられるか。
     */
    public function canToggleStaffVisibility(): bool
    {
        return $this->isManager() || $this->isSubManager();
    }
}
