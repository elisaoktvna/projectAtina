<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;
    protected $fillable = [
        'farmer_code',
        'name_of_farmer', //pengelola
        'name_of_caretaker',  //pendega
        'assistant_of_farmer', //anemer
        'telephone_number',
        'farm_location',
        'status',
    ];


    /**
     * RELASI: Satu petani bisa memiliki banyak tambak.
     */
    public function ponds()
    {
        return $this->hasMany(Pond::class, 'farmer_id');
    }
}
