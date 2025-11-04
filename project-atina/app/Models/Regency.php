<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regency extends Model
{
    use HasFactory;
    protected $fillable = ['regency_name'];

    public function subdistricts()
    {
        return $this->hasMany(Subdistrict::class);
    }
}


