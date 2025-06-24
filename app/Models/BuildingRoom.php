<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\BuildingRoomStatusEnum;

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

    public function getStatusTypeLabelAttribute()
    {
        if ($this->status_type_id) {
            return BuildingRoomStatusEnum::from($this->status_type_id)->label();
        }
        return '';
    }
}
