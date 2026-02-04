<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class BuildingImportFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'building_import_files';

    protected $guarded = ['id'];

    protected $appends = ['encrypt_id'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function getEncryptIdAttribute()
    {
        return Crypt::encrypt($this->id);
    }
}
