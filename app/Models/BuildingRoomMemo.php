<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\BuildingRoomStatusEnum;
use Illuminate\Support\Facades\Crypt;

class BuildingRoomMemo extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_room_memos';

    protected $guarded = ['id'];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public function building_room()
    {
        return $this->belongsTo(BuildingRoom::class, 'building_room_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function getStatusTypeLabelAttribute()
    {
        if ($this->status_type_id) {
            return BuildingRoomStatusEnum::from($this->status_type_id)->label();
        }
        return '';
    }

    public function getEncryptIdAttribute()
    {
        return Crypt::encrypt($this->id);
    }
}
