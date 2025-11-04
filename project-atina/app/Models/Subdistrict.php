<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subdistrict extends Model
{
    use HasFactory;

    protected $fillable = [
        'regency_id',
        'subdistrict_name',
    ];

    public function regency()
    {
        return $this->belongsTo(Regency::class);
    }

    /**
     * Relasi: Satu subdistrict punya banyak villages
     */
    public function villages()
    {
        return $this->hasMany(Village::class);
    }

    // public function pond()
    // {
    //     return $this->hasMany(Pond::class, 'id_subdistrict');
    // }

}
