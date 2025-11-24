<?php

namespace App\Models;



use App\Models\Farmer;
use App\Models\Inspection;
use App\Models\MilkfishSeedSpread;
use App\Models\OtherSpeciesSeedSpread;
use App\Models\Registration;
use App\Models\Regency;
use App\Models\ShrimpSeedSpread;
use App\Models\Subdistrict;
use App\Models\SupportingInput;
use App\Models\User;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pond extends Model
{
    use HasFactory;
    protected $fillable = [
        'registration_id',
        'farmer_id',
        'regency_id',      // Sesuai migrasi
        'subdistrict_id',  // Sesuai migrasi
        'village_id',
        'inspector_id',
        'code',
        'name_of_farm',
        'total_pond',
        'coordinates',
        'total_area',
        'effective_area',
        'farm_status',
        'legality_of_farm',
        'path_pdf',
        'path_pdf_kesepakatan',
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

    // revisi
    public function regency()
    {
        return $this->belongsTo(Regency::class);
    }

    /**
     * [BARU] RELASI: Tambak ini berlokasi di satu Kecamatan.
     */
    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class);
    }

    /**
     * RELASI: Tambak ini berlokasi di satu Desa.
     */
    public function village()
    {
        return $this->belongsTo(Village::class);
    }
    // end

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

     public function latestInspection()
    {
        return $this->hasOne(Inspection::class, 'pond_id')->latestOfMany();
    }

    public function latestFinishedHarvest()
    {
        return $this->hasOne(HarvestMonitor::class, 'pond_id')
                    ->where('status', 'harvested')
                    ->latestOfMany('harvest_date');
    }
}
