<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherSpeciesSeedSpread extends Model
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
        'source_of_stock',
        'species',
        'remarks',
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
