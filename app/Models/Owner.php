<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Owner extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'owners';

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
    ];
    public function building_rooms()
    {
        return $this->hasMany(BuildingRoom::class);
    }
}
