<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShrimpSeedSpread extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_pond',
        'inspection_id ',
        'date',
        'type_of_stock',
        'stock_age',
        'total_release',
        'number_of_pond',
        'name',
        'name_of_supplier',
        'area',
        'harvest_plan',
    ];

    public function pond()
    {
        return $this->belongsTo(Pond::class, 'id_pond');
    }

    public function inspection()
    {
        return $this->belongsTo(Inspection::class);
    }
}
