<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\BuildingRoomStatusEnum;
use Illuminate\Support\Facades\Crypt;

class BuildingRoomReminder extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_room_reminders';

    protected $guarded = ['id'];

    public function building_room()
    {
        return $this->belongsTo(BuildingRoom::class, 'building_room_id');
    }
    public function getEncryptIdAttribute()
    {
        return Crypt::encrypt($this->id);
    }

    /**
     * リマインド日時が過去かどうかを判定する
     *
     * @return bool
     */
    public function is_past()
    {
        return \Carbon\Carbon::parse($this->reminder_at)->isPast();
    }
}
