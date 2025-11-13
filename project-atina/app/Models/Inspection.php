<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory;

    /**
     * Properti $fillable yang lengkap sesuai dengan migrasi database.
     * Ini adalah daftar kolom yang diizinkan untuk diisi secara massal (mass assignment).
     */
    protected $fillable = [
        'kode_inspeksi',
        'pond_id',
        'user_id',
        'tanggal_kunjungan',
        'status',
        'path_pdf',
        'full_form_data',
        'supervisor_id',
        'supervisor_approved_at',
        'manager_id',
        'manager_approved_at',

        'ttd_supervisor',
        'ttd_manager',
    ];

    /**
     * Properti $casts untuk otomatis mengubah tipe data.
     * 'full_form_data' akan otomatis menjadi array saat diakses.
     */
    protected $casts = [
        'full_form_data' => 'array',
        'tanggal_kunjungan' => 'date',
        'supervisor_approved_at' => 'datetime',
        'manager_approved_at' => 'datetime',
    ];

    // ======================================================
    // RELASI "DIMILIKI OLEH" (belongsTo)
    // ======================================================

    /**
     * Setiap inspeksi dimiliki oleh SATU tambak.
     */
    public function pond()
    {
        return $this->belongsTo(Pond::class, 'pond_id');
    }

    /**
     * Setiap inspeksi dibuat oleh SATU user (Inspektur).
     */
    public function inspector()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Setiap inspeksi diverifikasi oleh SATU user (Supervisor).
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Setiap inspeksi disetujui oleh SATU user (Manajer).
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // ======================================================
    // RELASI "MEMILIKI BANYAK" (hasMany)
    // ======================================================

    /**
     * Relasi ke data tebar benih udang.
     * Relasi ini baru akan berisi data SETELAH proses approval dijalankan.
     */
    public function shrimpSeedSpreads()
    {
        return $this->hasMany(ShrimpSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data tebar benih bandeng.
     */
    public function milkfishSeedSpreads()
    {
        return $this->hasMany(MilkfishSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data tebar benih spesies lain.
     */
    public function otherSpeciesSeedSpreads()
    {
        return $this->hasMany(OtherSpeciesSeedSpread::class, 'inspection_id');
    }

    /**
     * Relasi ke data panen.
     */
    public function inspectionHarvests()
    {
        return $this->hasMany(InspectionHarvest::class, 'inspection_id');
    }

    /**
     * Relasi ke data bahan penunjang.
     */
    public function supportingInputs()
    {
        return $this->hasMany(SupportingInput::class, 'inspection_id');
    }

}
