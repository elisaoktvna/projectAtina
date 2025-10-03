<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_inspeksi',
        'pond_id',
        'user_id', // ID Inspektur
        'tanggal_kunjungan',
        'model_inspeksi',
    ];

    // ======================================================
    // RELASI "DIMILIKI OLEH" (belongsTo)
    // ======================================================

    /**
     * WAJIB DITAMBAHKAN: Relasi ke Pond.
     * Setiap inspeksi dimiliki oleh SATU tambak.
     */
    public function pond()
    {
        return $this->belongsTo(Pond::class, 'pond_id');
    }

    /**
     * WAJIB DITAMBAHKAN: Relasi ke User (Inspektur).
     * Setiap inspeksi dilakukan oleh SATU user.
     */
    public function inspector()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // ======================================================
    // RELASI "MEMILIKI BANYAK" (hasMany)
    // ======================================================

    /**
     * Relasi ke data tebar benih udang yang dicatat selama inspeksi ini.
     */
    public function shrimpSeedSpreads()
    {
        return $this->hasMany(ShrimpSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data tebar benih bandeng yang dicatat selama inspeksi ini.
     */
    public function milkfishSeedSpreads()
    {
        return $this->hasMany(MilkfishSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data tebar benih spesies lain yang dicatat selama inspeksi ini.
     */
    public function otherSpeciesSeedSpreads()
    {
        return $this->hasMany(OtherSpeciesSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data input pendukung yang dicatat selama inspeksi ini.
     * PERBAIKAN NAMA: Sebaiknya gunakan nama plural (supportingInputs)
     */
    public function supportingInputs()
    {
        return $this->hasMany(SupportingInput::class, 'inspection_id');
    }

    /**
     * Relasi ke data panen yang dicatat selama inspeksi ini.
     */
    public function inspectionHarvests()
    {
        return $this->hasMany(InspectionHarvest::class, 'inspection_id');
    }

}
