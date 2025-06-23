<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class BuildingRoom extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_rooms';

    protected $guarded = ['id'];

    public function building()
    {
        return $this->belongsTo(Building::class, 'building_id');
    }
}
