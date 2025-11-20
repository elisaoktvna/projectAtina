<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportingInput extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_pond',
        'inspection_id ',
        'date',
        'name_of_input',
        'number_of_pond',
        'quantity',
        'unit',
        'name_of_supplier',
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
