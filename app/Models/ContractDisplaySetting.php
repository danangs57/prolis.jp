<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractDisplaySetting extends Model
{
    use HasFactory;

    protected $table = 'contract_display_settings';

    protected $guarded = ['id'];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'term_start_month' => 'integer',
        'hidden_before_month' => 'date',
    ];
}
