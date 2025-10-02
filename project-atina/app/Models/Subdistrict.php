<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subdistrict extends Model
{
    use HasFactory;

    protected $fillable = [
        'subdistrict_name',
    ];

    public function pond()
    {
        return $this->hasMany(Pond::class, 'id_subdistrict');
    }
}
