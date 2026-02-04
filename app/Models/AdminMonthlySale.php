<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminMonthlySale extends Model
{
    use HasFactory;

    protected $table = 'admin_monthly_sales';

    protected $guarded = ['id'];

    protected $casts = [
        'target_month' => 'date',
    ];

    protected $attributes = [
        'amount' => 0,
        'collection_amount' => 0,
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
