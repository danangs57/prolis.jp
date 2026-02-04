<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlyContract extends Model
{
    use HasFactory;

    protected $table = 'admin_monthly_contracts';

    protected $guarded = ['id'];

    protected $casts = [
        'target_month' => 'date',
    ];

    protected $attributes = [
        'contract_count' => 0,
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
