<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Enums\PrefTypeEnum;

class Building extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'buildings';

    protected $guarded = ['id'];

    public function building_rooms()
    {
        return $this->hasMany(BuildingRoom::class, 'building_id')
            ->orderByRaw('CAST(room_number AS UNSIGNED) ASC');
    }

    public function import_files()
    {
        return $this->hasMany(BuildingImportFile::class)->orderBy('created_at', 'desc');
    }

    public function getPrefectureTypeLabelAttribute()
    {
        if ($this->prefecture_type_id) {
            return PrefTypeEnum::from($this->prefecture_type_id)->label();
        }
        return '';
    }
}
