<?php

namespace App\Models;



use App\Models\Farmer;
use App\Models\Subdistrict;
use App\Models\ShrimpSeedSpread;
use App\Models\MilkfishSeedSpread;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pond extends Model
{
    use HasFactory;
    protected $fillable = [
        'registration_id',
        'farmer_id',
        'subdistrict_id',
        'inspector_id',
        'code',
        'name_of_farm',
        'village',
        'regency',
        'coordinates',
        'total_area',
        'effective_area',
        'farm_status',
        'legality_of_farm',
        'path_pdf',
        'registration_date',
        'registered_by_initials',
        'activity_start_hour',
        'activity_end_hour',
    ];

    /**
     * Casting tipe data.
     */
    protected $casts = [
        'registration_date' => 'date',
        'activity_start_hour' => 'datetime',
        'activity_end_hour' => 'datetime',
    ];

    /**
     * RELASI: Tambak ini berasal dari satu Pendaftaran.
     */
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class);
    }

    /**
     * RELASI BARU: Tambak ini diinspeksi oleh satu User (Inspektur).
     */
    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    // ======================================================
    //           RELASI "MEMILIKI BANYAK" (hasMany)
    // ======================================================

    public function shrimpSeedSpreads()
    {
        // [PERBAIKAN] Menggunakan 'pond_id' sesuai standar Laravel
        return $this->hasMany(ShrimpSeedSpread::class, 'id_pond');
    }

    /**
     * RELASI BARU: Tambak ini memiliki banyak data tebar benih bandeng.
     */
    public function milkfishSeedSpreads()
    {
        return $this->hasMany(MilkfishSeedSpread::class, 'id_pond');
    }

    /**
     * RELASI BARU: Tambak ini memiliki banyak data tebar benih spesies lain.
     */
    public function otherSpeciesSeedSpreads()
    {
        return $this->hasMany(OtherSpeciesSeedSpread::class, 'id_pond');
    }

    /**
     * RELASI BARU: Tambak ini memiliki banyak data input pendukung.
     */
    public function supportingInputs()
    {
        return $this->hasMany(SupportingInput::class, 'id_pond');
    }

    // ======================================================
    //   RELASI EFISIEN "MEMILIKI SATU YANG TERBARU" (latestOfMany)
    // ======================================================

    public function latestShrimpSeedSpread()
    {
        return $this->hasOne(ShrimpSeedSpread::class, 'id_pond')->latestOfMany();
    }

    public function latestMilkfishSeedSpread()
    {
        return $this->hasOne(MilkfishSeedSpread::class, 'id_pond')->latestOfMany();
    }

    public function latestOtherSpeciesSeedSpread()
    {
        return $this->hasOne(OtherSpeciesSeedSpread::class, 'id_pond')->latestOfMany();
    }

    public function latestSupportingInput()
    {
        return $this->hasOne(SupportingInput::class, 'id_pond')->latestOfMany();
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'pond_id');
    }
}
