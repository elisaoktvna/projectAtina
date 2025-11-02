<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;
    protected $fillable = [
        'village_name',
        'subdistrict_id'
    ];

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class);
    }

    public function ponds()
    {
        return $this->hasMany(Pond::class);
    }
}

