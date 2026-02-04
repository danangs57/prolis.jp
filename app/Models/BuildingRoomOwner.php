<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\BuildingRoomStatusEnum;
use Illuminate\Support\Facades\Crypt;

class BuildingRoomOwner extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_room_owners';

    protected $guarded = ['id'];

    protected $casts = [
        'is_main_owner' => 'boolean',
        'is_history' => 'boolean',
    ];

    public function building_room()
    {
        return $this->belongsTo(BuildingRoom::class, 'building_room_id');
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }
}
