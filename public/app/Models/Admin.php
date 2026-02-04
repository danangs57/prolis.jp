<?php

namespace App\Models;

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
    ];

    public function building_rooms()
    {
        return $this->hasMany(BuildingRoom::class, 'charge_admin_id');
    }

    public function building_rooms_count($status_type)
    {
        return $this->building_rooms()->where('status_type_id', $status_type)->count();
    }
}
