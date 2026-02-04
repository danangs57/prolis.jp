<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\BuildingRoomStatusEnum;
use Illuminate\Support\Facades\Crypt;

class BuildingRoom extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_rooms';

    protected $guarded = ['id'];

    public function building()
    {
        return $this->belongsTo(Building::class, 'building_id');
    }

    public function owners()
    {
        return $this->hasMany(BuildingRoomOwner::class, 'building_room_id')
            ->where('is_history', false)
            ->orderByDesc('is_main_owner')
            ->orderBy('id');
    }

    public function pastOwners()
    {
        return $this->hasMany(BuildingRoomOwner::class, 'building_room_id')
            ->where('is_history', true)
            ->orderByDesc('updated_at');
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function building_room_memos_order_by_id_desc()
    {
        return $this->hasMany(BuildingRoomMemo::class)
            ->orderByDesc('is_pinned')
            ->orderByDesc('id');
    }

    public function getLatestDisplayMemoAttribute()
    {
        return $this->getRelationValue('latestDisplayMemo');
    }

    public function latestDisplayMemo()
    {
        return $this->hasOne(BuildingRoomMemo::class)
            ->orderByDesc('is_pinned')
            ->orderByDesc('id');
    }

    public function getLatestDisplayMemosAttribute()
    {
        return $this->getRelationValue('latestDisplayMemos');
    }

    public function latestDisplayMemos()
    {
        return $this->hasMany(BuildingRoomMemo::class)
            ->orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->limit(5);
    }
    public function building_room_reminders_not_completed_order_by_id_desc()
    {
        return $this->hasMany(BuildingRoomReminder::class)->whereNull('completed_at')->orderBy('reminder_at', 'asc');
    }
    public function building_room_reminders_order_by_id_desc()
    {
        return $this->hasMany(BuildingRoomReminder::class)->orderBy('id', 'desc');
    }
    public function building_room_reminders_completed_order_by_completed_at()
    {
        return $this->hasMany(BuildingRoomReminder::class)
            ->whereNotNull('completed_at')
            ->orderBy('completed_at', 'desc');
    }
    public function building_room_reminder_not_completed_order_by_reminder_at()
    {
        return $this->hasOne(BuildingRoomReminder::class)->whereNull('completed_at')->orderBy('reminder_at', 'asc');
    }
    public function getStatusTypeLabelAttribute()
    {
        if ($this->status_type_id) {
            return BuildingRoomStatusEnum::from($this->status_type_id)->label();
        }
        return '';
    }

    public function charge_admin()
    {
        return $this->belongsTo(Admin::class, 'charge_admin_id');
    }

    public function getEncryptIdAttribute()
    {
        return Crypt::encrypt($this->id);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'charge_admin_id');
    }

    public function contract_price_text()
    {
        return $this->contract_price
            ? number_format($this->contract_price) . '円'
            : '';
    }
}
