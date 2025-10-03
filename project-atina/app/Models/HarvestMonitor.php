<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestMonitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'pond_id',
        'harvest_date',
        'species',
        'total_kg',
        'size_ll',
        'size_l',
        'size_m',
        'size_s',
        'size_ss',
        'size_c',
        'size_reject',
        'sell_to_other',
        'findings_of_non_conformity',
        'user_id',
    ];
}
