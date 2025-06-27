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

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function building_room_memos_order_by_id_desc()
    {
        return $this->hasMany(BuildingRoomMemo::class)->orderBy('id', 'desc');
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
